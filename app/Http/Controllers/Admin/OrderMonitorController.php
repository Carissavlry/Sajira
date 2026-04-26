<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentProof;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderMonitorController extends Controller
{
    public function index()
    {
        $query = Order::with(['consumer', 'merchant', 'items']);

        if (request('status') && request('status') !== 'all') {
            $query->where('status', request('status'));
        }
        if (request('deliv_mtd') && request('deliv_mtd') !== 'all') {
            $query->where('deliv_mtd', request('deliv_mtd'));
        }
        if (request('pay_mtd') && request('pay_mtd') !== 'all') {
            $query->where('pay_mtd', request('pay_mtd'));
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        $summary = [
            'all'        => Order::count(),
            'pending'    => Order::where('status', 'pending')->count(),
            'paid'       => Order::where('status', 'paid')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped'    => Order::where('status', 'shipped')->count(),
            'completed'  => Order::where('status', 'completed')->count(),
            'cancelled'  => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'summary'));
    }

    public function show(Order $order)
    {
        $order->load(['consumer', 'merchant', 'items.product', 'paymentProof']);
        return view('admin.orders.show', compact('order'));
    }

    public function verifyPayment(Order $order)
    {
        $proof = $order->paymentProof;

        if (!$proof) {
            return back()->with('error', 'Bukti transfer tidak ditemukan.');
        }

        // Update payment proof
        $proof->update([
            'payment_status' => 'confirmed',
            'verified_at'    => now(),
            'verified_by'    => auth()->id(),
        ]);

        // Update order status
        $order->update([
            'status'          => 'processing',
            'pay_verified_at' => now(),
        ]);

        return back()->with('success', "Pembayaran order {$order->order_number} berhasil dikonfirmasi. Status pesanan diubah ke Diproses.");
    }

    public function rejectPayment(Request $request, Order $order)
    {
        $request->validate([
            'rejection_note' => ['nullable', 'string', 'max:500'],
        ]);

        $proof = $order->paymentProof;

        if (!$proof) {
            return back()->with('error', 'Bukti transfer tidak ditemukan.');
        }

        // Update payment proof
        $proof->update([
            'payment_status' => 'rejected',
            'rejection_note' => $request->rejection_note,
            'verified_at'    => now(),
            'verified_by'    => auth()->id(),
        ]);

        // Kembalikan status order ke pending
        $order->update([
            'status'          => 'pending',
            'pay_verified_at' => null,
        ]);

        return back()->with('error', "Pembayaran order {$order->order_number} ditolak. Consumer perlu upload ulang bukti transfer.");
    }

    public function exportCsv(): StreamedResponse
    {
        $orders = Order::with(['consumer', 'merchant'])->latest()->get();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="pesanan-sajira-' . now()->format('Ymd') . '.csv"',
        ];

        return response()->stream(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No. Order', 'Pembeli', 'Email Pembeli', 'Toko', 'Status', 'Pengiriman', 'Pembayaran', 'Total', 'Tanggal']);
            foreach ($orders as $o) {
                fputcsv($handle, [
                    $o->order_number,
                    $o->consumer->name  ?? '-',
                    $o->consumer->email ?? '-',
                    $o->merchant->store_name ?? '-',
                    $o->status,
                    $o->deliv_mtd,
                    $o->pay_mtd,
                    $o->total_price,
                    $o->created_at->format('d/m/Y H:i'),
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }
}