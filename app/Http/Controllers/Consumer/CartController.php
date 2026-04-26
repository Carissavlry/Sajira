<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\MerchantProfile;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        // ── Deteksi format lama (single-merchant) → reset otomatis ──
        // Format lama: ['merch_id' => int, 'items' => [...]]
        // Format baru: [merchant_id => ['merchant' => [...], 'items' => [...]]]
        if (!empty($cart) && isset($cart['merch_id'])) {
            session()->forget('cart');
            $cart = [];
            session()->flash('info', 'Keranjang direset karena pembaruan sistem. Silakan tambah produk kembali.');
        }

        session(['cart_badge_seen' => true]);
        return view('consumer.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity'   => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::with('merchant')->findOrFail($request->product_id);

        if (!$product->is_active || !$product->merchant->isApproved()) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Produk tidak tersedia.'], 422);
            }
            return back()->with('error', 'Produk tidak tersedia.');
        }

        if (!$product->isAvailableNow()) {
            $reason = $product->getUnavailableReason() ?? 'Produk tidak tersedia saat ini.';
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'error' => $reason]);
            }
            return back()->with('error', $reason);
        }

        if ($product->stock < $request->quantity) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Stok tidak mencukupi.'], 422);
            }
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        if ($product->max_per_user && $request->quantity > $product->max_per_user) {
            $msg = "Maksimal pembelian produk ini adalah {$product->max_per_user} per transaksi.";
            if ($request->expectsJson()) {
                return response()->json(['error' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        // ── Multi-merchant cart structure ──────────────────────────
        $cart    = session('cart', []);
        $mid     = $product->merch_id;
        $pid     = $product->id;

        // Init merchant bucket jika belum ada
        if (!isset($cart[$mid])) {
            $cart[$mid] = [
                'merchant' => [
                    'id'         => $product->merchant->id,
                    'store_name' => $product->merchant->store_name,
                    'photo'      => $product->merchant->photo,
                    'address'    => $product->merchant->address,
                ],
                'items' => [],
            ];
        }

        if (isset($cart[$mid]['items'][$pid])) {
            $newQty = $cart[$mid]['items'][$pid]['qty'] + $request->quantity;

            if ($product->stock < $newQty) {
                if ($request->expectsJson()) {
                    return response()->json(['error' => 'Stok tidak mencukupi untuk jumlah tersebut.'], 422);
                }
                return back()->with('error', 'Stok tidak mencukupi untuk jumlah tersebut.');
            }

            if ($product->max_per_user && $newQty > $product->max_per_user) {
                $msg = "Maksimal pembelian produk ini adalah {$product->max_per_user} per transaksi.";
                if ($request->expectsJson()) {
                    return response()->json(['error' => $msg], 422);
                }
                return back()->with('error', $msg);
            }

            $cart[$mid]['items'][$pid]['qty'] = $newQty;
        } else {
            $cart[$mid]['items'][$pid] = [
                'product' => [
                    'id'           => $product->id,
                    'name'         => $product->name,
                    'photo'        => $product->photo,
                    'disc_price'   => $product->disc_price,
                    'pickup_mtd'   => $product->pickup_mtd,
                    'stock'        => $product->stock,
                    'max_per_user' => $product->max_per_user,
                ],
                'qty' => $request->quantity,
            ];
        }

        session(['cart' => $cart]);
        session(['cart_badge_seen' => false]);

        // Total qty untuk merchant ini
        $merchantQty = collect($cart[$mid]['items'])->sum('qty');
        // Total qty global
        $totalQty = collect($cart)->sum(fn($b) => collect($b['items'])->sum('qty'));

        if ($request->expectsJson()) {
            return response()->json([
                'success'       => true,
                'message'       => "'{$product->name}' ditambahkan ke keranjang.",
                'total_items'   => $totalQty,
                'merchant_qty'  => $merchantQty,
                'merchant_id'   => $mid,
            ]);
        }

        return back()->with('success', "'{$product->name}' ditambahkan ke keranjang.");
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id'  => ['required', 'exists:products,id'],
            'merchant_id' => ['required'],
            'quantity'    => ['required', 'integer', 'min:1'],
        ]);

        $cart = session('cart', []);
        $mid  = $request->merchant_id;
        $pid  = $request->product_id;

        if (!isset($cart[$mid]['items'][$pid])) {
            if ($request->expectsJson()) return response()->json(['error' => 'Produk tidak ada di keranjang.'], 422);
            return back()->with('error', 'Produk tidak ada di keranjang.');
        }

        $product = Product::find($pid);

        if ($product->stock < $request->quantity) {
            if ($request->expectsJson()) return response()->json(['error' => 'Stok tidak mencukupi.'], 422);
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        if ($product->max_per_user && $request->quantity > $product->max_per_user) {
            $msg = "Maksimal pembelian produk ini adalah {$product->max_per_user} per transaksi.";
            if ($request->expectsJson()) return response()->json(['error' => $msg], 422);
            return back()->with('error', $msg);
        }

        $cart[$mid]['items'][$pid]['qty'] = $request->quantity;
        $cart[$mid]['items'][$pid]['product']['max_per_user'] = $product->max_per_user;
        session(['cart' => $cart]);

        $totalQty = collect($cart)->sum(fn($b) => collect($b['items'])->sum('qty'));

        if ($request->expectsJson()) {
            return response()->json([
                'success'     => true,
                'total_items' => $totalQty,
            ]);
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id'  => ['required'],
            'merchant_id' => ['required'],
        ]);

        $cart = session('cart', []);
        $mid  = $request->merchant_id;
        $pid  = $request->product_id;

        unset($cart[$mid]['items'][$pid]);

        if (empty($cart[$mid]['items'])) unset($cart[$mid]);
        if (empty($cart)) session()->forget('cart');
        else session(['cart' => $cart]);

        $totalQty = collect($cart)->sum(fn($b) => collect($b['items'])->sum('qty'));

        if ($request->expectsJson()) {
            return response()->json([
                'success'     => true,
                'total_items' => $totalQty,
            ]);
        }

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clearMerchant(Request $request)
    {
        $request->validate(['merchant_id' => ['required']]);

        $cart = session('cart', []);
        unset($cart[$request->merchant_id]);

        if (empty($cart)) {
            session()->forget('cart');
        } else {
            session(['cart' => $cart]);
        }

        return back()->with('success', 'Keranjang merchant dikosongkan.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Keranjang dikosongkan.');
    }
}