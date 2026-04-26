<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $tab    = $request->get('tab', 'all');
        $search = $request->get('search', '');

        $query = Order::where('consumer_id', auth()->id())
            ->with(['merchant', 'items', 'paymentProof'])
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('merchant', fn($m) => $m->where('store_name', 'like', "%{$search}%"));
                });
            })
            ->latest();

        match($tab) {
            'active'    => $query->whereIn('status', ['pending', 'paid', 'processing', 'shipped']),
            'completed' => $query->where('status', 'completed'),
            'cancelled' => $query->where('status', 'cancelled'),
            default     => null, // all
        };

        $orders = $query->paginate(10)->withQueryString();

        $counts = [
            'all'       => Order::where('consumer_id', auth()->id())->count(),
            'active'    => Order::where('consumer_id', auth()->id())->whereIn('status', ['pending','paid','processing','shipped'])->count(),
            'completed' => Order::where('consumer_id', auth()->id())->where('status', 'completed')->count(),
            'cancelled' => Order::where('consumer_id', auth()->id())->where('status', 'cancelled')->count(),
        ];

        return view('consumer.orders.index', compact('orders', 'tab', 'counts', 'search'));
    }

    public function show(Order $order)
    {
        if ($order->consumer_id !== auth()->id()) abort(403);
        $order->load(['merchant', 'items.product', 'paymentProof']);
        return view('consumer.orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        if ($order->consumer_id !== auth()->id()) abort(403);

        if (!$order->canCancel()) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diproses merchant.');
        }

        DB::beginTransaction();
        try {
            // Restore stok
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $order->update([
                'status'       => 'cancelled',
                'cancelled_at' => now(),
                'refund_status' => $order->needsRefund() ? 'pending' : 'none',
            ]);

            Notification::send(
                $order->consumer_id,
                'order_cancelled',
                "Pesanan {$order->order_number} Dibatalkan",
                'Pesananmu telah berhasil dibatalkan.',
                route('consumer.orders.show', $order)
            );

            DB::commit();

            $msg = $order->needsRefund()
                ? 'Pesanan dibatalkan. Refund akan diproses oleh admin.'
                : 'Pesanan berhasil dibatalkan.';

            return back()->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan pesanan.');
        }
    }

    public function reorder(Order $order)
    {
        if ($order->consumer_id !== auth()->id()) abort(403);

        $cart = session('cart', []);
        $mid  = $order->merch_pr_id;

        $order->load('items.product');

        foreach ($order->items as $item) {
            $product = $item->product;
            if (!$product || !$product->is_active || $product->stock < 1) continue;

            $qty = min($item->quantity, $product->stock);

            $cart[$mid]['items'][$product->id] = [
                'qty'     => $qty,
                'product' => [
                    'id'         => $product->id,
                    'name'       => $product->name,
                    'price'      => $product->price,
                    'disc_price' => $product->disc_price,
                    'image'      => $product->image,
                ],
            ];
        }

        session(['cart' => $cart]);

        return redirect()->route('consumer.checkout.index', ['merchant_id' => $mid])
            ->with('success', 'Item pesanan sebelumnya berhasil ditambahkan ke keranjang!');
    }
}