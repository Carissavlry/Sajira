<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order)
    {
        if ($order->consumer_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'completed') {
            return back()->with('error', 'Hanya pesanan selesai yang bisa diulas.');
        }

        if ($order->review()->exists()) {
            return back()->with('error', 'Pesanan ini sudah diulas.');
        }

        $request->validate([
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        Review::create([
            'order_id'            => $order->id,
            'consumer_id'         => auth()->id(),
            'merchant_profile_id' => $order->merch_pr_id,
            'rating'              => $request->rating,
            'comment'             => $request->comment,
        ]);

        return back()->with('success', 'Ulasan berhasil dikirim!');
    }
}