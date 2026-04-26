@extends('layouts.app')
@section('title', 'Toko Disuspend')
@section('content')

<div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md">

        {{-- Card Utama --}}
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

            {{-- Header Merah --}}
            <div class="bg-gradient-to-br from-red-500 to-red-600 px-8 py-10 text-center">
                <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white mb-2">Toko Disuspend</h1>
                <p class="text-red-100 text-sm">Akses toko Anda telah dinonaktifkan sementara</p>
            </div>

            {{-- Body --}}
            <div class="px-8 py-7">

                {{-- Info Toko --}}
                <div class="flex items-center gap-3 bg-gray-50 rounded-2xl p-4 mb-6">
                    @if(auth()->user()->merchantProfile->photo)
                        <img src="{{ asset_url(auth()->user()->merchantProfile->photo) }}"
                             class="w-12 h-12 rounded-xl object-cover flex-shrink-0 grayscale">
                    @else
                        <div class="w-12 h-12 rounded-xl bg-gray-200 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18"/>
                            </svg>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-gray-800 truncate">{{ auth()->user()->merchantProfile->store_name }}</p>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-100 text-red-600 rounded-full text-xs font-bold mt-0.5">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                            </svg>
                            Suspended
                        </span>
                    </div>
                </div>

                {{-- Alasan Suspend --}}
                @if(auth()->user()->merchantProfile->rejection_reason)
                <div class="bg-red-50 border border-red-100 rounded-2xl p-4 mb-6">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-red-700 mb-1">Alasan Suspend:</p>
                            <p class="text-sm text-red-600">{{ auth()->user()->merchantProfile->rejection_reason }}</p>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Dampak --}}
                <div class="bg-gray-50 rounded-2xl p-4 mb-6">
                    <p class="text-xs font-bold text-gray-600 mb-3 uppercase tracking-wide">Kondisi saat ini:</p>
                    <div class="space-y-2.5">
                        <div class="flex items-start gap-2.5">
                            <div class="w-5 h-5 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                            </div>
                            <p class="text-sm text-gray-600">Toko tidak tampil di pencarian consumer</p>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <div class="w-5 h-5 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                            </div>
                            <p class="text-sm text-gray-600">Produk tidak bisa dipesan oleh consumer</p>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <div class="w-5 h-5 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </div>
                            <p class="text-sm text-gray-600">Data & riwayat pesanan tetap tersimpan</p>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <div class="w-5 h-5 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            </div>
                            <p class="text-sm text-gray-600">Toko bisa diaktifkan kembali oleh admin</p>
                        </div>
                    </div>
                </div>

                {{-- Kontak Admin --}}
                <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 mb-6">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-blue-700 mb-1">Butuh bantuan?</p>
                            <p class="text-sm text-blue-600">Hubungi tim admin Sajira untuk informasi lebih lanjut mengenai status suspend toko Anda.</p>
                        </div>
                    </div>
                </div>

                {{-- Tombol Keluar --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-gray-800 text-white rounded-2xl font-semibold text-sm hover:bg-gray-900 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H2.25"/>
                        </svg>
                        Keluar dari Akun
                    </button>
                </form>

            </div>
        </div>

        {{-- Footer --}}
        <p class="text-center text-xs text-gray-400 mt-5">
            © {{ date('Y') }} Sajira. Platform Jual Sisa Makanan.
        </p>
    </div>
</div>

@endsection
