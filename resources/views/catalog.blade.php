@extends('layouts.main')
@section('title', 'Koleksi Parfum — Penahero')

@section('content')

  {{-- Header --}}
  <section class="bg-white py-16 border-b border-gray-100">
    <div class="max-w-[1280px] mx-auto px-6">
      {{-- Heading --}}
      <div class="max-w-3xl mx-auto text-center">
        <h1 class="font-serif text-4xl md:text-5xl font-light text-[#064E3B]">
          Koleksi Parfum Penahero
        </h1>
        <p class="mt-4 text-gray-500 text-base leading-relaxed">
          Temukan karakter aroma yang sesuai dengan kepribadian,
          aktivitas, dan momen favoritmu melalui koleksi parfum
          premium Penahero.
        </p>
      </div>
      {{-- Search + Filter --}}
      <form method="GET" action="{{ route('catalog') }}" class="mt-10 flex flex-col items-center">
        {{-- Search --}}
        <div class="w-full max-w-xl">
          <div
            class="flex items-center gap-3 bg-white border border-gray-200 rounded-full px-5 py-3 shadow-sm focus-within:border-[#0F766E] focus-within:ring-2 focus-within:ring-emerald-100 transition">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0" />
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari parfum favoritmu..."
              class="w-full bg-transparent outline-none text-gray-700 placeholder-gray-400 text-sm">
          </div>
        </div>
        {{-- Filter --}}
        <div class="flex flex-wrap justify-center gap-3 mt-6">
          @foreach(['Semua', 'Fresh', 'Sweet', 'Woody', 'Oriental', 'Floral'] as $f)
                <button type="submit" name="filter" value="{{ $f }}" class="px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-200 border
                                        {{ $activeFilter == $f
            ? 'bg-[#0F766E] text-white border-[#0F766E] shadow'
            : 'bg-white border-gray-200 text-gray-600 hover:border-[#0F766E] hover:text-[#0F766E] hover:bg-emerald-50'
                                        }}">
                  {{ $f }}
                </button>
          @endforeach
        </div>
      </form>
    </div>
  </section>
  {{-- Grid --}}
  <section class="py-12 bg-white">
    <div class="max-w-[1280px] mx-auto px-6">
      @if($products->isEmpty())
        <div class="text-center py-20 text-gray-400">
          <div class="text-5xl mb-4">🌿</div>
          <p class="text-lg">Parfum tidak ditemukan.</p>
          <a href="{{ route('catalog') }}" class="mt-4 inline-block text-sm text-[#0F766E] hover:underline">Reset filter</a>
        </div>
      @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach($products as $product)
            <a href="{{ route('product.show', $product->slug) }}"
              class="group bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
              <div class="aspect-[3/4] relative overflow-hidden">

                @if($product->image)
                  <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                @else
                  <div class="w-full h-full bg-gradient-to-b {{ $product->gradient_class }}"></div>
                @endif

                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent"></div>

                <div class="absolute bottom-5 left-5 right-5">
                  <h3 class="font-serif text-2xl font-semibold text-white">
                    {{ $product->name }}
                  </h3>
                </div>

              </div>
              <div class="p-5">
                <div class="flex items-center gap-2 mb-3">
                  <span
                    class="text-[10px] font-medium tracking-widest uppercase text-[#9B7424] bg-[#F5EAD0] px-2.5 py-1 rounded-full">{{ $product->category->name }}</span>
                  <span
                    class="text-[10px] font-medium uppercase text-[#0F766E] bg-emerald-50 px-2.5 py-1 rounded-full">{{ $product->fragrance_family }}</span>
                </div>
                <div class="font-serif text-xl font-semibold text-[#064E3B] mb-1">{{ $product->name }}</div>
                <p class="text-sm text-gray-400 leading-relaxed line-clamp-2 mb-4">{{ $product->description }}</p>
                <span
                  class="inline-flex items-center gap-1.5 text-sm font-medium text-[#0F766E] group-hover:gap-3 transition-all">Lihat
                  Detail →</span>
              </div>
            </a>
          @endforeach
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
          <div class="flex justify-center items-center gap-2 mt-12">
            @if($products->onFirstPage())
              <span class="px-4 py-2 rounded-full text-sm text-gray-300 border border-gray-100">← Prev</span>
            @else
              <a href="{{ $products->previousPageUrl() }}"
                class="px-4 py-2 rounded-full text-sm text-gray-500 border border-gray-200 hover:border-[#0F766E] hover:text-[#0F766E] transition-colors">←
                Prev</a>
            @endif

            @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
              @if($page == $products->currentPage())
                <span class="px-4 py-2 rounded-full text-sm bg-[#0F766E] text-white">{{ $page }}</span>
              @else
                <a href="{{ $url }}"
                  class="px-4 py-2 rounded-full text-sm text-gray-500 border border-gray-200 hover:border-[#0F766E] transition-colors">{{ $page }}</a>
              @endif
            @endforeach

            @if($products->hasMorePages())
              <a href="{{ $products->nextPageUrl() }}"
                class="px-4 py-2 rounded-full text-sm text-gray-500 border border-gray-200 hover:border-[#0F766E] hover:text-[#0F766E] transition-colors">Next
                →</a>
            @else
              <span class="px-4 py-2 rounded-full text-sm text-gray-300 border border-gray-100">Next →</span>
            @endif
          </div>
        @endif
      @endif
    </div>
  </section>

@endsection