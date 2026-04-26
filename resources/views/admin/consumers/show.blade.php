@extends('layouts.admin')
@section('title', 'Detail Pengguna')
@section('content')

<div class="mb-5">
    <a href="{{ route('admin.consumers.index') }}"
       class="inline-flex items-center gap-1.5 text-green-600 hover:underline text-sm font-medium">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
        Kembali ke Data Pengguna
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Kolom Kiri --}}
    <div class="space-y-4">

        {{-- Profil --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex flex-col items-center text-center mb-5">
                @if($user->photo)
                    <img src="{{ Storage::url($user->photo) }}" 
                        class="w-20 h-20 rounded-full object-cover mb-3 ring-4 ring-gray-100"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="w-20 h-20 rounded-full bg-blue-100 items-center justify-center text-blue-600 font-bold text-2xl mb-3" style="display:none;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @else
                    <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-2xl mb-3">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <h2 class="text-lg font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-sm text-gray-400">{{ $user->email }}</p>
                @if($user->phone)
                    <p class="text-sm text-gray-500 mt-0.5">{{ $user->phone }}</p>
                @endif
            </div>
            <div class="space-y-2 text-sm">
                <div class="flex items-center justify-between py-2 border-t border-gray-50">
                    <span class="text-gray-500">Bergabung</span>
                    <span class="font-medium text-gray-700">{{ $user->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-t border-gray-50">
                    <span class="text-gray-500">Login via</span>
                    <span class="font-medium text-gray-700 capitalize">{{ $user->oauth_prov ?? 'Email' }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-t border-gray-50">
                    <span class="text-gray-500">Verifikasi Email</span>
                    @if($user->email_verified_at)
                        <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Terverifikasi</span>
                    @else
                        <span class="px-2 py-0.5 bg-red-100 text-red-600 rounded-full text-xs font-semibold">Belum</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Statistik --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-semibold text-gray-800 text-sm mb-4">Ringkasan Aktivitas</h3>
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-blue-50 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['total_orders'] }}</p>
                    <p class="text-xs text-blue-500 mt-0.5">Total Pesanan</p>
                </div>
                <div class="bg-green-50 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold text-green-600">{{ $stats['completed_orders'] }}</p>
                    <p class="text-xs text-green-500 mt-0.5">Selesai</p>
                </div>
                <div class="bg-red-50 rounded-xl p-3 text-center">
                    <p class="text-2xl font-bold text-red-500">{{ $stats['cancelled_orders'] }}</p>
                    <p class="text-xs text-red-400 mt-0.5">Dibatalkan</p>
                </div>
                <div class="bg-purple-50 rounded-xl p-3 text-center">
                    <p class="text-base font-bold text-purple-600">Rp {{ number_format($stats['total_spent']/1000, 0, ',', '.') }}k</p>
                    <p class="text-xs text-purple-400 mt-0.5">Total Belanja</p>
                </div>
            </div>
        </div>

        {{-- Alamat --}}
        @if($user->addresses->isNotEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h3 class="font-semibold text-gray-800 text-sm mb-3">Alamat Tersimpan</h3>
            <div class="space-y-2">
                @foreach($user->addresses as $addr)
                <div class="p-3 rounded-xl border {{ $addr->is_default ? 'border-green-200 bg-green-50' : 'border-gray-100 bg-gray-50' }}">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs font-semibold {{ $addr->is_default ? 'text-green-700' : 'text-gray-600' }}">{{ $addr->label }}</span>
                        @if($addr->is_default)
                            <span class="px-1.5 py-0.5 bg-green-200 text-green-700 rounded text-[10px] font-bold">Utama</span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500">{{ Str::limit($addr->full_address, 80) }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>

    {{-- Kolom Kanan: Riwayat Pesanan --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="p-5 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800 text-sm">Riwayat Pesanan</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $orders->total() }} pesanan total</p>
            </div>

            @if($orders->isEmpty())
                <div class="py-12 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108"/></svg>
                    </div>
                    <p class="font-semibold text-gray-500 text-sm">Belum ada pesanan</p>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($orders as $order)
                    @php
                        $badge = match($order->status) {
                            'pending'    => 'bg-yellow-100 text-yellow-700',
                            'paid'       => 'bg-blue-100 text-blue-700',
                            'processing' => 'bg-purple-100 text-purple-700',
                            'shipped'    => 'bg-orange-100 text-orange-700',
                            'completed'  => 'bg-green-100 text-green-700',
                            'cancelled'  => 'bg-red-100 text-red-700',
                            default      => 'bg-gray-100 text-gray-600',
                        };
                        $label = match($order->status) {
                            'pending'    => 'Menunggu', 'paid' => 'Dibayar', 'processing' => 'Diproses',
                            'shipped'    => 'Dikirim', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan',
                            default      => $order->status,
                        };
                    @endphp
                    <div class="px-5 py-4 flex items-start gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                <span class="font-mono text-xs text-gray-400">{{ $order->order_number }}</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">{{ $label }}</span>
                            </div>
                            <p class="text-sm font-semibold text-gray-800">{{ $order->merchant->store_name ?? '-' }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $order->items->count() }} item
                                · {{ $order->deliv_mtd === 'delivery' ? 'Delivery' : 'Take-away' }}
                                · {{ match($order->pay_mtd) { 'transfer' => 'Transfer', 'cod' => 'COD', default => 'Bayar di Tempat' } }}
                            </p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-sm font-bold text-gray-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
