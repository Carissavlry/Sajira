<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function show(Order $order)
    {
        if ($order->consumer_id !== auth()->id()) abort(403);

        // Mark pesan dari merchant sebagai sudah dibaca
        Message::where('order_id', $order->id)
            ->where('sender_role', 'merchant')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $order->messages()->with('sender')->get();

        return view('consumer.chat.show', compact('order', 'messages'));
    }

    public function send(Request $request, Order $order)
    {
        if ($order->consumer_id !== auth()->id()) abort(403);

        $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        Message::create([
            'order_id'    => $order->id,
            'sender_id'   => auth()->id(),
            'sender_role' => 'consumer',
            'body'        => $request->body,
        ]);

        return response()->json(['status' => 'ok']);
    }

    public function poll(Order $order)
    {
        if ($order->consumer_id !== auth()->id()) abort(403);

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