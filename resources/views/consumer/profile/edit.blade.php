@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')

<div class="max-w-2xl mx-auto px-4 py-6">

    <h1 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        <svg class="w-6 h-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
        </svg>
        Profil Saya
    </h1>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

        {{-- Foto Profil --}}
        <div class="flex items-center gap-5 mb-6 pb-6 border-b border-gray-100">
            <div class="w-20 h-20 rounded-full overflow-hidden bg-green-100 flex items-center justify-center">
                @if($user->photo)
                    <img src="{{ strpos($user->photo, 'http') === 0 ? $user->photo : asset_url($user->photo) }}" class="w-full h-full object-cover">
                @else
                    <span class="text-3xl font-bold text-green-600">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                @endif
            </div>
            <div>
                <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                <p class="text-sm text-gray-400">{{ $user->email }}</p>
                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">Consumer</span>
            </div>
        </div>

        <form method="POST" action="{{ route('consumer.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            {{-- Foto --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto Profil</label>
                <input type="file" name="photo" accept="image/*"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm">
            </div>

            {{-- Nama --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 @error('name') border-red-400 @enderror"
                    required>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- No HP --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500"
                    placeholder="08xxxxxxxxxx">
            </div>

            {{-- Alamat --}}
            <div class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-medium text-gray-700">Alamat Tersimpan</label>
                    <a href="{{ route('consumer.addresses.index') }}"
                        class="text-xs text-green-600 hover:underline font-medium flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Kelola Alamat
                    </a>
                </div>

                @php $addresses = auth()->user()->addresses()->orderByDesc('is_default')->get(); @endphp

                @if($addresses->isEmpty())
                    {{-- Belum ada alamat --}}
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-5 text-center">
                        <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                        </svg>
                        <p class="text-sm text-gray-500 mb-3">Kamu belum punya alamat tersimpan.</p>
                        <a href="{{ route('consumer.addresses.index') }}"
                            class="inline-flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-green-700 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                            Tambah Alamat Sekarang
                        </a>
                    </div>
                @else
                    {{-- Ada alamat tersimpan — bisa klik untuk set default --}}
                    <div class="space-y-2">
                        @foreach($addresses as $addr)
                        <div class="w-full text-left cursor-pointer addr-item"
                            data-id="{{ $addr->id }}"
                            data-default="{{ $addr->is_default ? '1' : '0' }}"
                            onclick="setDefaultAddress({{ $addr->id }})">
                            <div class="flex items-start gap-3 border-2 rounded-xl p-3 transition
                                {{ $addr->is_default
                                    ? 'border-green-400 bg-green-50'
                                    : 'border-gray-200 bg-white hover:border-green-300 hover:bg-green-50/50' }}"
                                id="addr-box-{{ $addr->id }}">
                                {{-- Radio visual --}}
                                <div class="mt-0.5 flex-shrink-0" id="addr-radio-{{ $addr->id }}">
                                    @if($addr->is_default)
                                        <div class="w-4 h-4 rounded-full border-2 border-green-500 flex items-center justify-center">
                                            <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                        </div>
                                    @else
                                        <div class="w-4 h-4 rounded-full border-2 border-gray-300"></div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold text-gray-800">{{ $addr->label ?? 'Alamat' }}</span>
                                        <span id="addr-badge-{{ $addr->id }}"
                                            class="{{ $addr->is_default ? '' : 'hidden' }} text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">
                                            Utama
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $addr->full_address ?? '-' }}</p>
                                </div>
                                <span id="addr-hint-{{ $addr->id }}"
                                    class="{{ $addr->is_default ? 'hidden' : '' }} text-[10px] text-gray-400 flex-shrink-0 mt-0.5">
                                    Jadikan utama
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-400 mt-2 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                        </svg>
                        Tap alamat untuk jadikan utama. Tambah atau hapus di <a href="{{ route('consumer.addresses.index') }}" class="text-green-600 underline">Kelola Alamat</a>.
                    </p>
                @endif
            </div>

            <button type="submit"
                class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@push('scripts')
<script>
const allAddressIds = [
    @foreach($addresses as $addr) {{ $addr->id }}, @endforeach
];

function setDefaultAddress(id) {
    fetch('{{ url("consumer/addresses") }}/' + id + '/default', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'X-HTTP-Method-Override': 'PATCH',
        },
        body: JSON.stringify({ _method: 'PATCH' })
    })
    .then(r => r.ok ? r.json() : Promise.reject(r))
    .then(() => {
        // Update UI semua alamat
        allAddressIds.forEach(function(addrId) {
            const box    = document.getElementById('addr-box-' + addrId);
            const radio  = document.getElementById('addr-radio-' + addrId);
            const badge  = document.getElementById('addr-badge-' + addrId);
            const hint   = document.getElementById('addr-hint-' + addrId);

            if (addrId === id) {
                box.className   = box.className.replace('border-gray-200 bg-white hover:border-green-300 hover:bg-green-50/50', 'border-green-400 bg-green-50');
                radio.innerHTML = '<div class="w-4 h-4 rounded-full border-2 border-green-500 flex items-center justify-center"><div class="w-2 h-2 rounded-full bg-green-500"></div></div>';
                badge.classList.remove('hidden');
                hint.classList.add('hidden');
            } else {
                box.className   = box.className.replace('border-green-400 bg-green-50', 'border-gray-200 bg-white hover:border-green-300 hover:bg-green-50/50');
                radio.innerHTML = '<div class="w-4 h-4 rounded-full border-2 border-gray-300"></div>';
                badge.classList.add('hidden');
                hint.classList.remove('hidden');
            }
        });
        if (typeof showToast === 'function') showToast('Alamat utama berhasil diubah.', 'success');
    })
    .catch(() => {
        if (typeof showToast === 'function') showToast('Gagal mengubah alamat utama.', 'error');
    });
}
</script>
@endpush
@endsection
