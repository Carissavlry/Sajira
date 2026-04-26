<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Message;
use App\Models\Notification;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $merchant = auth()->user()->merchantProfile;

        // Ambil semua order yang punya pesan, grouped by order
        $orders = Order::where('merch_pr_id', $merchant->id)
            ->whereHas('messages')
            ->with(['consumer', 'messages' => function($q) {
                $q->latest()->limit(1);
            }])
            ->withCount(['messages as unread_count' => function($q) {
                $q->where('sender_role', 'consumer')->whereNull('read_at');
            }])
            ->latest()
            ->get();

        $totalUnread = $orders->sum('unread_count');

        return view('merchant.chat.index', compact('orders', 'totalUnread'));
    }
    public function show(Order $order)
    {
        $merchant = auth()->user()->merchantProfile;
        if ($order->merch_pr_id !== $merchant->id) abort(403);

        // Mark pesan dari consumer sebagai sudah dibaca
        Message::where('order_id', $order->id)
            ->where('sender_role', 'consumer')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $order->messages()->with('sender')->get();

        return view('merchant.chat.show', compact('order', 'messages'));
    }

    public function send(Request $request, Order $order)
    {
        $merchant = auth()->user()->merchantProfile;
        if ($order->merch_pr_id !== $merchant->id) abort(403);

        $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        Message::create([
            'order_id'    => $order->id,
            'sender_id'   => auth()->id(),
            'sender_role' => 'merchant',
            'body'        => $request->body,
        ]);

        // Kirim notifikasi bell ke consumer
        $merchantName = auth()->user()->merchantProfile->store_name;
        Notification::send(
            $order->consumer_id,
            'chat',
            'Pesan baru dari ' . $merchantName,
            \Illuminate\Support\Str::limit($request->body, 60),
            '/consumer/orders/' . $order->id . '/chat'
        );

        return response()->json(['status' => 'ok']);
    }

    public function poll(Order $order)
    {
        $merchant = auth()->user()->merchantProfile;
        if ($order->merch_pr_id !== $merchant->id) abort(403);

        $messages = $order->messages()->with('sender')
            ->get()
            ->map(fn($m) => [
                'id'          => $m->id,
                'body'        => $m->body,
                'sender_role' => $m->sender_role,
                'sender_name' => $m->sender->name,
                'time'        => $m->created_at->format('H:i'),
            ]);

        return response()->json($messages);
    }
}