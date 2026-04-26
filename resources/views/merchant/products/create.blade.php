@extends('layouts.merchant')
@section('title', 'Tambah Produk')

@section('content')

<div class="mb-4">
    <a href="{{ route('merchant.products.index') }}" class="text-green-600 hover:underline text-sm">← Kembali</a>
</div>

<div class="max-w-2xl">
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-6">Tambah Produk Sajira</h2>

    <form method="POST" action="{{ route('merchant.products.store') }}" enctype="multipart/form-data">
        @csrf
        @include('merchant.products._form')
        <button type="submit"
            class="w-full bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition mt-4">
            Simpan Produk
        </button>
    </form>
</div>
</div>

@endsection
