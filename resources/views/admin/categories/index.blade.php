@extends('layouts.admin')
@section('title', 'Kelola Kategori')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-lg font-semibold text-gray-800">Kategori Produk</h2>
        <p class="text-sm text-gray-500">Kelola kategori untuk produk Sajira</p>
    </div>
    <a href="{{ route('admin.categories.create') }}"
       class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 transition">
        + Tambah
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    @if($categories->isEmpty())
        <div class="p-8 text-center text-gray-400">
            <p class="text-4xl mb-2">🏷️</p>
            <p>Belum ada kategori. Tambahkan kategori pertama!</p>
        </div>
    @else
        {{-- Desktop: Tabel --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-gray-500 font-medium">Nama Kategori</th>
                        <th class="px-5 py-3 text-left text-gray-500 font-medium">Slug</th>
                        <th class="px-5 py-3 text-left text-gray-500 font-medium">Jumlah Produk</th>
                        <th class="px-5 py-3 text-left text-gray-500 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($categories as $category)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-medium text-gray-800">{{ $category->name }}</td>
                        <td class="px-5 py-3 text-gray-400 font-mono text-xs">{{ $category->slug }}</td>
                        <td class="px-5 py-3">
                            <span class="bg-blue-50 text-blue-600 px-2 py-1 rounded-full text-xs font-medium">
                                {{ $category->products_count }} produk
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs hover:bg-gray-200">
                                    ✏️ Edit
                                </a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 bg-red-50 text-red-500 rounded-lg text-xs hover:bg-red-100"
                                        onclick="return confirm('Hapus kategori {{ $category->name }}?')">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile: Card List --}}
        <div class="md:hidden divide-y divide-gray-100">
            @foreach($categories as $category)
            <div class="p-4 flex items-center justify-between gap-3">
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800 text-sm">{{ $category->name }}</p>
                    <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $category->slug }}</p>
                    <span class="inline-block mt-1.5 bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full text-xs font-medium">
                        {{ $category->products_count }} produk
                    </span>
                </div>
                <div class="flex gap-2 shrink-0">
                    <a href="{{ route('admin.categories.edit', $category) }}"
                       class="p-2 bg-gray-100 text-gray-600 rounded-lg text-xs hover:bg-gray-200">
                        ✏️
                    </a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="p-2 bg-red-50 text-red-500 rounded-lg text-xs hover:bg-red-100"
                            onclick="return confirm('Hapus kategori {{ $category->name }}?')">
                            🗑️
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

@endsection
