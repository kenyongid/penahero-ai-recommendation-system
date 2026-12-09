@php

  $families = ['Fresh Aquatic', 'Fresh Citrus', 'Fresh Woody', 'Floral Powdery', 'Musky Powdery', 'Fresh Floral', 'Floral Fruity', 'Fruity Citrus', 'Aquatic Citrus', 'Sweet Vanilla', 'Woody Musky', 'Warm Woody', 'Spicy Woody', 'Oriental', 'Oud Musky'];

  $old = fn($field) => old($field, isset($product) ? $product->$field : '');
@endphp

@if($errors->any())
  <div class="bg-red-50 border border-red-100 rounded-xl px-4 py-3 text-sm text-red-600">
    <ul class="list-disc list-inside space-y-1">
      @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
  </div>
@endif

{{-- Row 1 --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
  <div>
    <label for="product-name" class="block text-xs font-medium text-gray-500 mb-1.5">Nama Produk <span
        class="text-red-400">*</span></label>
    <input type="text" id="product-name" name="name" value="{{ $old('name') }}" required
      class="w-full px-4 py-2.5 rounded-xl border-[1.5px] border-gray-200 bg-gray-50 text-sm text-gray-800 outline-none focus:border-[#0F766E] focus:bg-white transition-all"
      placeholder="Contoh: Fajr">
  </div>
  <div>
    <label for="product-category_id" class="block text-xs font-medium text-gray-500 mb-1.5">Koleksi <span class="text-red-400">*</span></label>
    <select id="product-category_id" name="category_id" required
      class="w-full px-4 py-2.5 rounded-xl border-[1.5px] border-gray-200 bg-gray-50 text-sm text-gray-700 outline-none focus:border-[#0F766E] focus:bg-white transition-all appearance-none">
      <option value="">— Pilih koleksi —</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->id }}" {{ (string) $old('category_id') === (string) $cat->id ? 'selected' : '' }}>
          {{ $cat->name }}
        </option>
      @endforeach
    </select>
  </div>
</div>

{{-- Row 2 --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
  <div>
    <label for="product-fragrance_family" class="block text-xs font-medium text-gray-500 mb-1.5">Fragrance Family <span
        class="text-red-400">*</span></label>
    <select id="product-fragrance_family" name="fragrance_family" required
      class="w-full px-4 py-2.5 rounded-xl border-[1.5px] border-gray-200 bg-gray-50 text-sm text-gray-700 outline-none focus:border-[#0F766E] focus:bg-white transition-all appearance-none">
      <option value="">— Pilih family —</option>
      @foreach($families as $f)
        <option value="{{ $f }}" {{ $old('fragrance_family') === $f ? 'selected' : '' }}>{{ $f }}</option>
      @endforeach
    </select>
  </div>
  <div>
    <label for="product-price" class="block text-xs font-medium text-gray-500 mb-1.5">Harga (Rp) <span class="text-red-400">*</span></label>
    <input type="number" id="product-price" name="price" value="{{ $old('price') }}" required min="0"
      class="w-full px-4 py-2.5 rounded-xl border-[1.5px] border-gray-200 bg-gray-50 text-sm text-gray-800 outline-none focus:border-[#0F766E] focus:bg-white transition-all"
      placeholder="185000">
  </div>
</div>

{{-- Description --}}
<div>
  <label for="product-description" class="block text-xs font-medium text-gray-500 mb-1.5">Deskripsi <span class="text-red-400">*</span></label>
  <textarea id="product-description" name="description" rows="3" required
    class="w-full px-4 py-2.5 rounded-xl border-[1.5px] border-gray-200 bg-gray-50 text-sm text-gray-700 outline-none focus:border-[#0F766E] focus:bg-white transition-all resize-none"
    placeholder="Deskripsi singkat parfum...">{{ $old('description') }}</textarea>
</div>
{{-- Gambar Produk --}}
<div>
  <label for="product-image" class="block text-xs font-medium text-gray-500 mb-1.5">
    Gambar Produk
  </label>

  @if(isset($product))
    @if($imageUrl = $product->publicImageUrl())
      <div class="mb-3">
        <img src="{{ $imageUrl }}" alt="{{ $product->name }}"
          class="w-32 h-32 object-cover rounded-xl border border-gray-200">
      </div>
    @else
      <p class="mb-3 text-xs text-gray-500">Foto belum tersedia. Unggah foto produk di bawah.</p>
    @endif
  @endif

  <input type="file" id="product-image" name="image" accept="image/*"
    class="w-full px-4 py-2.5 rounded-xl border-[1.5px] border-gray-200 bg-gray-50 text-sm text-gray-700 outline-none focus:border-[#0F766E] focus:bg-white transition-all">

  <p class="text-xs text-gray-400 mt-1">
    Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.
  </p>
</div>

{{-- Philosophy --}}
<div>
  <label for="product-philosophy" class="block text-xs font-medium text-gray-500 mb-1.5">Filosofi Produk</label>
  <textarea id="product-philosophy" name="philosophy" rows="3"
    class="w-full px-4 py-2.5 rounded-xl border-[1.5px] border-gray-200 bg-gray-50 text-sm text-gray-700 outline-none focus:border-[#0F766E] focus:bg-white transition-all resize-none"
    placeholder="Filosofi atau cerita di balik parfum ini...">{{ $old('philosophy') }}</textarea>
</div>

{{-- Notes --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
  @foreach([['notes_top', 'Top Notes', 'Bergamot, Lemon'], ['notes_mid', 'Middle Notes', 'Lavender, Rose'], ['notes_base', 'Base Notes', 'Musk, Sandalwood']] as [$n, $l, $p])
    <div>
      <label for="product-{{ $n }}" class="block text-xs font-medium text-gray-500 mb-1.5">{{ $l }}</label>
      <input type="text" id="product-{{ $n }}" name="{{ $n }}" value="{{ $old($n) }}"
        class="w-full px-4 py-2.5 rounded-xl border-[1.5px] border-gray-200 bg-gray-50 text-sm outline-none focus:border-[#0F766E] focus:bg-white transition-all"
        placeholder="{{ $p }}">
    </div>
  @endforeach
</div>

{{-- Occasions --}}
<div>
  <label for="product-occasions" class="block text-xs font-medium text-gray-500 mb-1.5">Cocok untuk Momen</label>
  <input type="text" id="product-occasions" name="occasions" value="{{ old(
  'occasions',
  isset($product)
  ? (is_array($product->occasions)
    ? implode(', ', $product->occasions)
    : $product->occasions)
  : ''
) }}"
    class="w-full px-4 py-2.5 rounded-xl border-[1.5px] border-gray-200 bg-gray-50 text-sm outline-none focus:border-[#0F766E] focus:bg-white transition-all"
    placeholder="Sehari-hari, Sholat, Formal, Hangout">
  <p class="text-xs text-gray-400 mt-1">Pisahkan dengan koma</p>
</div>

{{-- Gradient + Status --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
  <div>
    <label for="product-status" class="block text-xs font-medium text-gray-500 mb-1.5">Status <span class="text-red-400">*</span></label>
    <select id="product-status" name="status" required
      class="w-full px-4 py-2.5 rounded-xl border-[1.5px] border-gray-200 bg-gray-50 text-sm text-gray-700 outline-none focus:border-[#0F766E] focus:bg-white transition-all appearance-none">
      <option value="active" {{ $old('status') === 'active' ? 'selected' : '' }}>● Aktif</option>
      <option value="draft" {{ $old('status') === 'draft' ? 'selected' : '' }}>○ Draft</option>
    </select>
  </div>
</div>
