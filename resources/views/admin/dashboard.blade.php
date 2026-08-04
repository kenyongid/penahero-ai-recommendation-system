@extends('layouts.admin')
@section('title', 'Dashboard — Penahero Admin')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
  @foreach([
    ['🌿', 'Total Produk',   $stats['total_products'],   'Parfum aktif'],
    ['🏷️', 'Total Kategori', $stats['total_categories'], 'Lini koleksi'],
    ['💬', 'Total Chat',     $stats['total_chats'],      'Konsultasi AI'],
  ] as [$icon, $label, $val, $sub])
  <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <div class="text-2xl mb-3">{{ $icon }}</div>
    <div class="text-xs font-medium uppercase tracking-wider text-gray-400 mb-2">{{ $label }}</div>
    <div class="font-serif text-4xl font-light text-[#064E3B] mb-1">{{ $val }}</div>
    <div class="text-xs text-gray-400">{{ $sub }}</div>
  </div>
  @endforeach
</div>

{{-- Recent Products --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
  <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
    <h2 class="font-serif text-xl font-semibold text-[#064E3B]">Produk Terbaru</h2>
  </div>
  {{-- Search --}}
<div class="bg-white rounded-2xl border border-gray-100 p-5">

    <form method="GET" class="flex flex-col md:flex-row gap-3">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama parfum..."
            class="flex-1 px-4 py-3 rounded-xl border border-gray-200 focus:border-[#0F766E] focus:ring-0">

        <button
            type="submit"
            class="px-5 py-3 bg-[#0F766E] text-white rounded-xl hover:bg-[#064E3B] transition">
            Cari
        </button>

    </form>

</div>

  <div class="overflow-x-auto">
    <table class="w-full">
      <thead>
        <tr class="bg-gray-50 text-left">
          <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-400">Produk</th>
          <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-400">Koleksi</th>
          <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-400">Fragrance Family</th>
          <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-400">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-50">
        @foreach($products->take(5) as $product)
        <tr class="hover:bg-gray-50/50 transition-colors">

          {{-- Kolom Produk: gambar + nama + harga --}}
          <td class="px-6 py-4">
            <div class="flex items-center gap-3">
              <div class="w-10 h-[52px] rounded-lg overflow-hidden flex-shrink-0 bg-gray-100">
                <img
                  src="{{ $product->image
                          ? Storage::url($product->image)
                          : asset('images/no-image.jpg') }}"
                  alt="{{ $product->name }}"
                  class="w-full h-full object-cover">
              </div>

              <div>
                <div class="font-serif text-base font-semibold text-[#064E3B]">
                  {{ $product->name }}
                </div>
                <div class="text-xs text-gray-400">
                  {{ $product->formattedPrice() }}
                </div>
              </div>
            </div>
          </td>

          <td class="px-6 py-4 text-sm text-gray-600">
            {{ $product->category->name }}
          </td>

          <td class="px-6 py-4">
            <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-50 text-[#0F766E]">
              {{ $product->fragrance_family }}
            </span>
          </td>

          <td class="px-6 py-4">
            <span class="text-xs px-2.5 py-1 rounded-full
              {{ $product->status === 'active'
                  ? 'bg-green-100 text-green-700'
                  : 'bg-gray-100 text-gray-500' }}">
              {{ $product->status === 'active' ? 'Aktif' : 'Draft' }}
            </span>
          </td>

        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@endsection