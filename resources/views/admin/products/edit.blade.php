@extends('layouts.admin')
@section('title', 'Edit ' . $product->name . ' — Penahero Admin')

@section('content')
  <div class="max-w-2xl">
    <div class="flex flex-wrap items-center gap-3 mb-6">
      <a href="{{ route('admin.products.index') }}"
        class="text-sm text-gray-400 hover:text-[#0F766E] transition-colors">← Kembali</a>
      <span class="text-gray-300">/</span>
      <h1 class="font-serif text-2xl font-semibold text-[#064E3B]">Edit: {{ $product->name }}</h1>
    </div>

    {{-- START Form edit produk --}}
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
      class="bg-white rounded-2xl shadow-sm border border-gray-100 admin-product-form space-y-5">
      @csrf @method('PUT')
      @include('admin.products._form')
      <div class="flex flex-wrap gap-3 pt-2">
        <a href="{{ route('admin.products.index') }}"
          class="px-6 py-2.5 rounded-full border border-gray-200 text-sm text-gray-500 hover:border-gray-300 transition-colors">Batal</a>
        <button type="submit"
          class="px-6 py-2.5 bg-[#0F766E] text-white rounded-full text-sm font-medium hover:bg-[#064E3B] transition-colors">Perbarui
          Produk</button>
      </div>
    </form>
    {{-- END Form edit produk --}}
  </div>
@endsection