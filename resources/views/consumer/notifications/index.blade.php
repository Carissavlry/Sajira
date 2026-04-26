@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">

    <div class="flex items-center gap-3 mb-6">
        <h1 class="text-xl font-bold text-gray-800">🔔 Notifikasi</h1>
        <span class="text-sm text-gray-400">({{ $notifications->total() }} total)</span>
    </div>

    @if($notifications->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
            <p class="text-5xl mb-3">🔕</p>
            <p class="font-semibold text-gray-700">Belum ada notifikasi</p>
            <p class="text-sm text-gray-400 mt-1">Notifikasi akan muncul saat status pesananmu berubah.</p>
        </div>
    @else
        <div class="space-y-2">
            @foreach($notifications as $notif)
            @php
                $icons = [
                    'order_status'     => ['icon' => 'receipt_long', 'color' => 'text-blue-600', 'bg' => 'bg-blue-50'],
                    'payment_verified' => ['icon' => 'payments',     'color' => 'text-green-600','bg' => 'bg-green-50'],
                    'order_cancelled'  => ['icon' => 'cancel',       'color' => 'text-red-600',  'bg' => 'bg-red-50'],
                ];
                $style = $icons[$notif->type] ?? ['icon' => 'notifications', 'color' => 'text-gray-600', 'bg' => 'bg-gray-50'];
            @endphp
            <a href="{{ $notif->url ?? '#' }}"
               class="flex items-start gap-3 bg-white rounded-2xl px-4 py-3 border shadow-sm transition hover:shadow-md
                      {{ is_null($notif->read_at) ? 'border-green-200 bg-green-50/30' : 'border-gray-100' }}">
                <div class="w-10 h-10 rounded-xl {{ $style['bg'] }} flex items-center justify-center flex-shrink-0 mt-0.5">
                    <span class="material-symbols-outlined text-[20px] {{ $style['color'] }}">{{ $style['icon'] }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold text-gray-800 truncate">{{ $notif->title }}</p>
                        @if(is_null($notif->read_at))
                            <span class="w-2 h-2 bg-green-500 rounded-full flex-shrink-0"></span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $notif->body }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-6">{{ $notifications->links() }}</div>
    @endif

</div>
@endsection
