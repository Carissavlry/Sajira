@extends('layouts.admin')
@section('title', 'Tambah Kategori')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.categories.index') }}" class="text-green-600 hover:underline text-sm">
        ← Kembali ke Kategori
    </a>
</div>

<div class="max-w-lg">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">Tambah Kategori Baru</h2>

        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 @error('name') border-red-400 @enderror"
                    placeholder="Contoh: Makanan Berat, Minuman, Snack" required autofocus>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-green-600 text-white px-6 py-2 rounded-lg text-sm hover:bg-green-700 transition">
                    Simpan
                </button>
                <a href="{{ route('admin.categories.index') }}"
                   class="bg-gray-100 text-gray-600 px-6 py-2 rounded-lg text-sm hover:bg-gray-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
