@extends('layouts.main')
@section('title', $product->name . ' — Penahero')

@section('content')

  <div class="max-w-[1280px] mx-auto px-6 py-8">
    <a href="{{ route('catalog') }}"
      class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-[#0F766E] transition-colors mb-8">
      ← Kembali ke Katalog
    </a>

    {{-- ══ PRODUCT HERO ══ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 mb-20">

      {{-- Image --}}
      <div class="lg:sticky lg:top-24 self-start">
        <div class="aspect-[3/4] overflow-hidden">
          <img src="{{ $product->image
    ? Storage::url($product->image)
    : asset('images/no-image.jpg') }}" alt="{{ $product->name }}"
            class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        </div>
      </div>

      {{-- Info --}}
      <div class="flex flex-col justify-center">
        <span
          class="inline-block text-[10px] font-medium tracking-widest uppercase text-[#9B7424] bg-[#F5EAD0] px-3 py-1 rounded-full w-fit mb-4">{{ $product->category->name }}</span>
        <h1 class="font-serif text-5xl md:text-6xl font-light text-[#064E3B] leading-[1.05] mb-3">{{ $product->name }}
        </h1>
        <div
          class="inline-block text-[10px] font-medium uppercase text-[#0F766E] bg-emerald-50 px-3 py-1 rounded-full mb-5 w-fit">
          {{ $product->fragrance_family }}
        </div>
        <p class="text-gray-500 text-base leading-relaxed mb-6">{{ $product->description }}</p>
        <div class="font-serif text-3xl font-light text-[#064E3B] mb-8">{{ $product->formattedPrice() }}</div>

        {{-- Aroma Notes --}}
        @if($product->notes_top || $product->notes_mid || $product->notes_base)
          <div class="grid grid-cols-3 gap-3 mb-8">
            @foreach([['Top Notes', $product->notes_top], ['Middle Notes', $product->notes_mid], ['Base Notes', $product->notes_base]] as [$label, $val])
              @if($val)
                <div class="bg-gray-50 rounded-2xl p-4 text-center">
                  <div class="text-[10px] font-medium uppercase tracking-wider text-gray-400 mb-2">{{ $label }}</div>
                  <div class="font-serif text-sm font-semibold text-[#064E3B]">{{ $val }}</div>
                </div>
              @endif
            @endforeach
          </div>
        @endif

        <a href="{{ route('chatbot') }}?product={{ $product->slug }}"
          class="flex items-center justify-center gap-2 w-full py-4 bg-[#0F766E] text-white rounded-full font-medium text-sm hover:bg-[#064E3B] transition-all hover:-translate-y-0.5 shadow-sm mb-3">
          ✨ Tanya AI tentang {{ $product->name }}
        </a>
        <a href="{{ route('catalog') }}"
          class="flex items-center justify-center gap-2 w-full py-4 border-[1.5px] border-gray-200 text-[#064E3B] rounded-full font-medium text-sm hover:border-[#0F766E] hover:bg-emerald-50 transition-all">
          Lihat Koleksi Lainnya
        </a>
      </div>
    </div>
  </div>

  {{-- ══ PHILOSOPHY ══ --}}
  @if($product->philosophy)
    <section class="py-20 bg-[#FAFAF5]">
      <div class="max-w-[640px] mx-auto px-6 text-center">
        <div class="flex items-center justify-center mb-8">
          <div class="h-px bg-[#D4AF37]/60 flex-1 max-w-[60px]"></div>
          <div class="w-1.5 h-1.5 rounded-full bg-[#D4AF37] mx-4"></div>
          <div class="h-px bg-[#D4AF37]/60 flex-1 max-w-[60px]"></div>
        </div>
        <div class="text-[10px] font-medium tracking-widest uppercase text-[#D4AF37] mb-6">Filosofi Produk</div>
        <p class="font-serif text-2xl md:text-3xl font-light italic text-[#064E3B] leading-relaxed">
          {{ $product->philosophy }}
        </p>
        <div class="flex items-center justify-center mt-8">
          <div class="h-px bg-[#D4AF37]/60 flex-1 max-w-[60px]"></div>
          <div class="w-1.5 h-1.5 rounded-full bg-[#D4AF37] mx-4"></div>
          <div class="h-px bg-[#D4AF37]/60 flex-1 max-w-[60px]"></div>
        </div>
      </div>
    </section>
  @endif

  {{-- ══ OCCASIONS ══ --}}
  @if(!empty($product->occasions))
    @php
      // Pemetaan kata kunci → ikon. Dicek dengan "contains" (case-insensitive),
      // jadi "Kerja Kantoran" tetap kena kata kunci "kerja". Urutan array ini
      // PENTING — dicek dari atas ke bawah, jadi kata kunci yang lebih spesifik
      // harus ditaruh duluan (misal 'women' sebelum 'men', karena "women" itu
      // sendiri secara teks mengandung "men").
      $occasionIconMap = [
        // Ibadah / waktu sholat — diprioritaskan paling atas, ini identitas
        // khas brand Penahero
        'subuh' => '🕌',
        'dzuhur' => '🕌',
        'ashr' => '🕌',
        'maghrib' => '🕌',
        'isya' => '🕌',
        'sholat' => '🕌',
        'ibadah' => '🕌',

        // Audience/gender (kadang kesimpen di kolom occasions juga)
        'women' => '👩',
        'men' => '🧔',
        'unisex' => '🔄',
        'uniqe' => '💎',
        'unique' => '💎',

        // Waktu & suasana
        'dawn' => '🌅',
        'pagi' => '🌅',
        'sun' => '☀️',
        'daily' => '☀️',
        'sehari' => '☀️',
        'evening' => '🌆',
        'sore' => '🌆',
        'night' => '🌙',
        'malam' => '🌙',
        'warm' => '🌇',
        'calm' => '🍃',
        'tenang' => '🍃',
        'sendu' => '🍃',
        'relax' => '🍃',

        // Aktivitas & tempat
        'office' => '💼',
        'kerja' => '💼',
        'kantor' => '💼',
        'kuliah' => '🎓',
        'sport' => '🏃',
        'olahraga' => '🏃',
        'gym' => '🏋️',
        'hang' => '☕',
        'santai' => '☕',
        'casual' => '👕',
        'formal' => '🎩',
        'indoor' => '🏠',
        'outdoor' => '🌳',
        'cheer' => '😄',
        'energ' => '⚡',
        'pesta' => '✨',
        'acara' => '✨',
        'date' => '💫',
        'kencan' => '💫',
      ];

      $iconFor = function (string $occasion) use ($occasionIconMap) {
        $lower = mb_strtolower($occasion);
        foreach ($occasionIconMap as $keyword => $icon) {
          if (str_contains($lower, $keyword)) {
            return $icon;
          }
        }
        return '✦';
      };
    @endphp
    <section class="py-20 bg-white">
      <div class="max-w-[900px] mx-auto px-6 text-center">
        <div class="text-[10px] font-medium tracking-widest uppercase text-[#9B7424] mb-3">Momen &amp; Aktivitas</div>
        <h2 class="font-serif text-3xl md:text-4xl font-light text-[#064E3B] mb-12">Cocok Dipakai Saat</h2>

        <div class="flex flex-wrap justify-center gap-3">
          @foreach($product->occasions as $occasion)
            <div
              class="flex items-center gap-2.5 pl-4 pr-5 py-3 rounded-full border border-[#F5EAD0] bg-[#FDFBF3] hover:border-[#D4AF37]/60 hover:bg-[#F5EAD0] transition-all duration-300">
              <span class="text-base leading-none">{{ $iconFor($occasion) }}</span>
              <span class="text-sm font-medium text-[#064E3B]">{{ $occasion }}</span>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ══ RELATED ══ --}}
  @if($relatedProducts->isNotEmpty())
    <section class="py-16 bg-[#F8F9FA]">
      <div class="max-w-[1280px] mx-auto px-6">
        <h2 class="font-serif text-3xl font-light text-[#064E3B] mb-8">Parfum Serupa</h2>
        <div class="flex gap-5 overflow-x-auto pb-4 scrollbar-hide">
          @foreach($relatedProducts as $rel)
            <a href="{{ route('product.show', $rel->slug) }}"
              class="group flex-shrink-0 w-56 bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
              <div class="aspect-[3/4] overflow-hidden relative">
                <img src="{{ $rel->image ? Storage::url($rel->image) : asset('images/no-image.jpg') }}" alt="{{ $rel->name }}"
                  class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>

                <div class="absolute bottom-4 left-4 right-4">
                  <span class="font-serif text-lg font-semibold text-white">
                    {{ $rel->name }}
                  </span>
                </div>
              </div>

              <div class="p-4">
                <div class="font-serif text-base font-semibold text-[#064E3B] mb-1">{{ $rel->name }}</div>
                <div class="text-xs text-gray-400 mb-3">{{ $rel->fragrance_family }}</div>
                <span class="text-xs font-medium text-[#0F766E] group-hover:underline">Lihat Detail →</span>
              </div>
            </a>
          @endforeach
        </div>
      </div>
    </section>
  @endif

@endsection