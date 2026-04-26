<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function upload(Request $request, Order $order)
    {
        if ($order->consumer_id !== auth()->id()) {
            abort(403);
        }

        if ($order->pay_mtd !== 'transfer') {
            return back()->with('error', 'Metode pembayaran bukan transfer.');
        }

        // ── Cek: ada bukti yang sudah confirmed → tidak bisa upload ulang ──
        if ($order->paymentProof && $order->paymentProof->payment_status === 'confirmed') {
            return back()->with('error', 'Pembayaran sudah dikonfirmasi, tidak perlu upload ulang.');
        }

        // ── Cek: order sudah selesai atau dibatalkan ──
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'Pesanan tidak dapat diubah.');
        }

        $request->validate([
            'proof_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $path = $request->file('proof_photo')
            ->store('payment-proofs', 'public');

        if ($order->paymentProof) {
            // Upload ulang (bukti sebelumnya ditolak) → update record
            $order->paymentProof->update([
                'proof_photo'      => $path,
                'payment_status'   => 'pending',
                'uploaded_at'      => now(),
                'rejection_note'   => null,
            ]);
        } else {
            // Upload pertama kali
            $order->paymentProof()->create([
                'proof_photo' => $path,
                'uploaded_at' => now(),
            ]);
        }

        return back()->with('success', 'Bukti transfer berhasil diupload. Menunggu konfirmasi merchant.');
    }
}