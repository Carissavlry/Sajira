<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Notification;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $merchant = auth()->user()->merchantProfile;

        $query = Order::where('merch_pr_id', $merchant->id)
            ->with(['consumer', 'items']);

        // ── Filter Status ─────────────────────────────────────
        $statusFilter = request('status', 'all');

        if ($statusFilter === 'perlu_aksi') {
            // Gabungan pending + paid (keduanya butuh tindakan merchant)
            $query->whereIn('status', ['pending', 'paid']);
        } elseif ($statusFilter && $statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        // ── Search ────────────────────────────────────────────
        if (request('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('consumer', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        // ── Summary untuk badge tab ───────────────────────────
        $summary = [
            'all'        => Order::where('merch_pr_id', $merchant->id)->count(),
            'pending'    => Order::where('merch_pr_id', $merchant->id)->where('status', 'pending')->count(),
            'paid'       => Order::where('merch_pr_id', $merchant->id)->where('status', 'paid')->count(),
            'processing' => Order::where('merch_pr_id', $merchant->id)->where('status', 'processing')->count(),
            'shipped'    => Order::where('merch_pr_id', $merchant->id)->where('status', 'shipped')->count(),
            'completed'  => Order::where('merch_pr_id', $merchant->id)->where('status', 'completed')->count(),
            'cancelled'  => Order::where('merch_pr_id', $merchant->id)->where('status', 'cancelled')->count(),
        ];

        return view('merchant.orders.index', compact('orders', 'summary'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load(['consumer', 'items.product', 'paymentProof']);
        return view('merchant.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorizeOrder($order);

        $request->validate([
            'status' => ['required', 'in:processing,shipped,completed'],
        ]);

        // ── Transisi berdasarkan metode pengiriman ────────────
        // Take-away : processing → completed (tidak perlu shipped)
        // Delivery  : processing → shipped → completed
        $validTransitions = [
            'paid'       => ['processing'],
            'processing' => $order->deliv_mtd === 'delivery'
                                ? ['shipped', 'completed']
                                : ['completed'],
            'shipped'    => ['completed'],
        ];

        if ($order->isCancelled()) {
            return back()->with('error', 'Pesanan sudah dibatalkan oleh consumer.');
        }

        $allowed = $validTransitions[$order->status] ?? [];

        if (!in_array($request->status, $allowed)) {
            return back()->with('error', 'Perubahan status tidak valid.');
        }

        $order->update(['status' => $request->status]);

        $labels = [
            'processing' => 'Sedang Diproses',
            'shipped'    => 'Sedang Dikirim',
            'completed'  => 'Selesai',
        ];

        $messages = [
            'processing' => 'Pesananmu sedang diproses oleh merchant.',
            'shipped'    => 'Pesananmu sedang dalam perjalanan ke alamatmu.',
            'completed'  => 'Pesananmu telah selesai. Terima kasih!',
        ];

        Notification::send(
            $order->consumer_id,
            'order_status',
            "Pesanan {$order->order_number} — {$labels[$request->status]}",
            $messages[$request->status],
            route('consumer.orders.show', $order)
        );

        return back()->with('success', "Status pesanan diperbarui ke {$labels[$request->status]}.");
    }

    public function confirmOrder(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan tidak bisa dikonfirmasi.');
        }

        $order->update(['status' => 'processing']);

        Notification::send(
            $order->consumer_id,
            'order_status',
            "Pesanan {$order->order_number} — Sedang Diproses",
            'Pesananmu telah dikonfirmasi dan sedang diproses oleh merchant.',
            route('consumer.orders.show', $order)
        );

        return back()->with('success', 'Pesanan berhasil dikonfirmasi dan sedang diproses.');
    }

    public function rejectOrder(Request $request, Order $order)
    {
        $this->authorizeOrder($order);

        if (!in_array($order->status, ['pending', 'processing'])) {
            return back()->with('error', 'Pesanan tidak bisa ditolak.');
        }

        $order->update([
            'status'       => 'cancelled',
            'cancelled_at' => now(),
        ]);

        Notification::send(
            $order->consumer_id,
            'order_cancelled',
            "Pesanan {$order->order_number} Ditolak",
            'Maaf, pesananmu ditolak oleh merchant.',
            route('consumer.orders.show', $order)
        );

        return back()->with('success', 'Pesanan berhasil ditolak.');
    }

    public function confirmPayment(Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->isCancelled()) {
            return back()->with('error', 'Pesanan sudah dibatalkan, tidak bisa dikonfirmasi.');
        }

        $proof = $order->paymentProof;

        if (!$proof) {
            return back()->with('error', 'Bukti pembayaran tidak ditemukan.');
        }

        $proof->update([
            'payment_status' => 'confirmed',
            'verified_at'    => now(),
            'verified_by'    => auth()->id(),
        ]);

        $order->update([
            'status'          => 'processing',
            'pay_verified_at' => now(),
        ]);

        Notification::send(
            $order->consumer_id,
            'payment_verified',
            "Pembayaran {$order->order_number} Dikonfirmasi",
            'Pembayaranmu telah dikonfirmasi. Pesanan sedang diproses.',
            route('consumer.orders.show', $order)
        );

        return back()->with('success', 'Pembayaran dikonfirmasi. Status pesanan diperbarui ke Diproses.');
    }

    public function rejectPayment(Request $request, Order $order)
    {
        $this->authorizeOrder($order);

        if ($order->isCancelled()) {
            return back()->with('error', 'Pesanan sudah dibatalkan, tidak bisa ditolak.');
        }

        $proof = $order->paymentProof;

        if (!$proof) {
            return back()->with('error', 'Bukti pembayaran tidak ditemukan.');
        }

        $proof->update([
            'payment_status' => 'rejected',
            'verified_at'    => now(),
            'verified_by'    => auth()->id(),
            'rejection_note' => $request->rejection_note,
        ]);

        $order->update(['status' => 'pending']);

        return back()->with('success', 'Pembayaran ditolak. Consumer perlu upload ulang bukti transfer.');
    }

    private function authorizeOrder(Order $order): void
    {
        $merchant = auth()->user()->merchantProfile;

        if (!$merchant || $order->merch_pr_id !== $merchant->id) {
            abort(403);
        }
    }
}