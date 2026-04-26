<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\MerchantProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\UserAddress;
use App\Models\Voucher;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('consumer.cart.index')
                ->with('error', 'Keranjang Anda kosong.');
        }

        $mid = $request->query('merchant_id', array_key_first($cart));

        if (!isset($cart[$mid])) {
            return redirect()->route('consumer.cart.index')
                ->with('error', 'Merchant tidak ditemukan di keranjang.');
        }

        $merchantCart = $cart[$mid];
        $merchant     = MerchantProfile::find($mid);

        // Ambil semua alamat consumer, default address di atas
        $addresses = auth()->user()->addresses()
            ->orderByDesc('is_default')
            ->get();

        return view('consumer.checkout', compact('merchantCart', 'merchant', 'mid', 'addresses'));
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);
        $mid  = $request->merchant_id;

        if (empty($cart[$mid]['items'])) {
            return redirect()->route('consumer.cart.index')
                ->with('error', 'Keranjang untuk merchant ini kosong.');
        }

        $request->validate([
            'merchant_id'  => ['required'],
            'deliv_mtd'    => ['required', 'in:takeaway,delivery'],
            'pay_mtd'      => ['required', 'in:transfer,bayar_ditempat,cod'],
            'deliv_addr'   => ['required_if:deliv_mtd,delivery', 'nullable', 'string'],
            'notes'        => ['nullable', 'string', 'max:500'],
            'cons_lat'     => ['nullable', 'numeric'],
            'cons_lng'     => ['nullable', 'numeric'],
            'voucher_code' => ['nullable', 'string'],
        ]);

        // ── Validasi jarak delivery ────────────────────────────────
        if ($request->deliv_mtd === 'delivery' && $request->selected_address_id) {
            $addr     = UserAddress::find($request->selected_address_id);
            $merchant = MerchantProfile::find($mid);

            if ($addr && $merchant && $addr->latitude && $addr->longitude) {
                $dist      = $this->haversine(
                    (float) $merchant->latitude, (float) $merchant->longitude,
                    (float) $addr->latitude,     (float) $addr->longitude
                );
                $maxRadius = ($merchant->delivery_radius ?? 5) + 5;

                if ($dist > $maxRadius) {
                    return back()->with('error',
                        "Alamat pengiriman terlalu jauh ({$dist} km dari merchant). Batas maksimal delivery adalah {$maxRadius} km."
                    );
                }
            }
        }

        $validPayment = [
            'takeaway' => ['transfer', 'bayar_ditempat'],
            'delivery' => ['transfer', 'cod'],
        ];

        if (!in_array($request->pay_mtd, $validPayment[$request->deliv_mtd])) {
            return back()->with('error', 'Metode pembayaran tidak sesuai dengan metode pengiriman.');
        }

        $cartItems = $cart[$mid]['items'];

        DB::beginTransaction();
        try {
            foreach ($cartItems as $pid => $item) {
                $product = Product::lockForUpdate()->find($pid);
                if (!$product || !$product->is_active) {
                    throw new \Exception("Produk '{$item['product']['name']}' tidak tersedia.");
                }
                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok '{$product->name}' tidak mencukupi. Sisa stok: {$product->stock}.");
                }
            }

            $totalPrice = collect($cartItems)->sum(
                fn($item) => $item['product']['disc_price'] * $item['qty']
            );

            // Proses voucher
            $voucherId      = null;
            $discountAmount = 0;


            if ($request->filled('voucher_code')) {
                $voucher = Voucher::where('code', strtoupper($request->voucher_code))->first();
                if ($voucher) {

                    if ($voucher->isValid((float) $totalPrice, (int) $mid)) {
                        $discountAmount = $voucher->calculateDiscount((float) $totalPrice);
                        $voucherId      = $voucher->id;
                    }
                }
            }

            $finalTotal = max(0, $totalPrice - $discountAmount);

            $order = Order::create([
                'order_number'    => Order::generateOrderNumber(),
                'consumer_id'     => auth()->id(),
                'merch_pr_id'     => $mid,
                'deliv_mtd'       => $request->deliv_mtd,
                'pay_mtd'         => $request->pay_mtd,
                'status'          => 'pending',
                'total_price'     => $finalTotal,
                'deliv_addr'      => $request->deliv_addr,
                'cons_lat'        => $request->cons_lat ?? session('consumer_lat'),
                'cons_lng'        => $request->cons_lng ?? session('consumer_lng'),
                'notes'           => $request->notes,
                'voucher_id'      => $voucherId,
                'discount_amount' => $discountAmount,
            ]);

            // Increment used_count voucher
            if ($voucherId) {
                Voucher::where('id', $voucherId)->increment('used_count');
            }

            foreach ($cartItems as $pid => $item) {
                $product = Product::find($pid);
                $order->items()->create([
                    'product_id'  => $pid,
                    'prod_name'   => $product->name,
                    'price_order' => $product->disc_price,
                    'quantity'    => $item['qty'],
                    'subtotal'    => $product->disc_price * $item['qty'],
                ]);
                $product->decrement('stock', $item['qty']);
            }

            DB::commit();

            // Hapus hanya bucket merchant ini dari cart
            $cart = session('cart', []);
            unset($cart[$mid]);
            if (empty($cart)) {
                session()->forget('cart');
            } else {
                session(['cart' => $cart]);
            }

            return redirect()->route('consumer.orders.show', $order)
                ->with('success', "Pesanan {$order->order_number} berhasil dibuat!");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
    
    private function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $R    = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a    = sin($dLat / 2) * sin($dLat / 2)
              + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
              * sin($dLng / 2) * sin($dLng / 2);
        return round($R * 2 * atan2(sqrt($a), sqrt(1 - $a)), 2);
    }
}