@extends('layouts.merchant')
@section('title', 'Chat')
@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h1 class="text-lg font-bold text-gray-800">Chat</h1>
            <p class="text-xs text-gray-400">Pesan masuk dari consumer</p>
        </div>
        @if($totalUnread > 0)
        <span class="bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
            {{ $totalUnread }} belum dibaca
        </span>
        @endif
    </div>

    @if($orders->isEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-10 text-center">
        <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
            <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/>
            </svg>
        </div>
        <p class="text-sm text-gray-400">Belum ada chat masuk</p>
    </div>
    @else
    <div class="space-y-2">
        @foreach($orders as $order)
        @php $lastMsg = $order->messages->first(); @endphp
        <a href="{{ route('merchant.orders.chat', $order) }}"
           class="flex items-center gap-3 bg-white rounded-2xl shadow-sm border p-4 hover:border-green-300 hover:shadow-md transition-all
                  {{ $order->unread_count > 0 ? 'border-green-200' : 'border-gray-100' }}">
            {{-- Avatar --}}
            <div class="w-11 h-11 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0 text-green-700 font-bold text-sm">
                {{ strtoupper(substr($order->consumer->name, 0, 1)) }}
            </div>
            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between">
                    <p class="font-semibold text-gray-800 text-sm truncate">{{ $order->consumer->name }}</p>
                    <p class="text-xs text-gray-400 flex-shrink-0 ml-2">{{ $lastMsg?->created_at->format('H:i') }}</p>
                </div>
                <p class="text-xs text-gray-400 font-mono mb-0.5">{{ $order->order_number }}</p>
                <p class="text-xs text-gray-500 truncate">
                    {{ $lastMsg ? ($lastMsg->sender_role === 'merchant' ? 'Kamu: ' : '') . $lastMsg->body : 'Belum ada pesan' }}
                </p>
            </div>
            {{-- Unread Badge --}}
            @if($order->unread_count > 0)
            <span class="w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center flex-shrink-0">
                {{ $order->unread_count }}
            </span>
            @endif
        </a>
        @endforeach
    </div>
    @endif
</div>
@endsection
