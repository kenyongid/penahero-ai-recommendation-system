{{-- ═══════════════════════════════════════════════
HERO SECTION — Fully Responsive
Masalah lama:
1. w-[900px] h-[760px] — fixed size, tidak muat di HP
2. 4 kartu absolute positioned — overflow di layar kecil
3. Font terlalu besar di mobile
4. Padding terlalu besar di mobile

Solusi:
• Mobile : teks + tombol → gambar produk sederhana
• Tablet : teks kiri + showcase produk kanan (lebih kecil)
• Desktop : layout penuh dengan 4 kartu sisi
═══════════════════════════════════════════════ --}}

<section
    class="relative overflow-hidden bg-gradient-to-br from-[#064E3B] via-[#0F766E] to-[#0B5C57] min-h-screen flex items-center">

    {{-- Background glow --}}
    <div class="absolute inset-0 pointer-events-none">
        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] rounded-full bg-[#D4AF37]/10 blur-[120px]">
        </div>
    </div>

    <div class="relative w-full max-w-[1400px] mx-auto px-5 sm:px-8 py-16 sm:py-20 lg:py-24">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

            {{-- ═══════════ LEFT — Teks & CTA ═══════════ --}}
            <div class="lg:col-span-5 text-center lg:text-left">

                {{-- Badge --}}
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur px-4 py-2 text-xs sm:text-sm text-white border border-white/10">
                    ✨ AI Powered Recommendation
                </span>

                {{-- Headline --}}
                <h1
                    class="mt-6 font-serif text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-light leading-[1.08] text-white">
                    Temukan Aroma
                    <br>
                    yang <span class="text-[#D4AF37]">Mencerminkan</span>
                    <br>
                    Karaktermu
                </h1>

                {{-- Subtitle --}}
                <p class="mt-6 text-base sm:text-lg leading-7 sm:leading-8 text-white/70 max-w-xl mx-auto lg:mx-0">
                    Jelajahi koleksi parfum Penahero dan dapatkan rekomendasi parfum
                    yang sesuai dengan karaktermu melalui teknologi AI berbasis RAG.
                </p>

                {{-- CTA Buttons --}}
                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3">
                    <a href="{{ route('chatbot') }}"
                        class="w-full sm:w-auto rounded-full bg-[#D4AF37] px-7 py-3.5 text-sm font-semibold text-[#064E3B] hover:bg-[#c9a430] hover:scale-105 transition-all duration-200 text-center">
                        ✨ Mulai Konsultasi AI
                    </a>
                    <a href="{{ route('catalog') }}"
                        class="w-full sm:w-auto rounded-full border border-white/25 px-7 py-3.5 text-sm text-white hover:bg-white/10 transition-all duration-200 text-center">
                        Jelajahi Katalog →
                    </a>
                </div>

                {{-- Statistics --}}
                <div class="mt-12 grid grid-cols-3 gap-6 max-w-sm mx-auto lg:mx-0">
                    <div class="text-center lg:text-left">
                        <div class="font-serif text-3xl sm:text-4xl text-white">10+</div>
                        <div class="mt-1 text-xs sm:text-sm text-white/55">Koleksi Parfum</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="font-serif text-3xl sm:text-4xl text-white">2</div>
                        <div class="mt-1 text-xs sm:text-sm text-white/55">Lini Koleksi</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="font-serif text-3xl sm:text-4xl text-white">AI</div>
                        <div class="mt-1 text-xs sm:text-sm text-white/55">Recommendation</div>
                    </div>
                </div>

            </div>

            {{-- ═══════════ RIGHT — Product Showcase ═══════════ --}}
            <div class="lg:col-span-7">

                {{-- ── MOBILE & TABLET (< lg): Simplified showcase ── --}} <div class="lg:hidden flex justify-center">

                    <div class="relative w-full max-w-xs sm:max-w-sm">

                        {{-- AI Badge --}}
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2 z-10">
                            <div class="bg-white rounded-full shadow-lg px-4 py-2 whitespace-nowrap">
                                <span class="text-xs font-medium text-[#0F766E]">✨ AI Recommendation</span>
                            </div>
                        </div>

                        {{-- Hero Product --}}
                        <a href="{{ route('product.show', $heroProduct->slug) }}" class="block group">

                            @if($heroProduct->publicImageUrl())
                                <img src="{{ $heroProduct->publicImageUrl() }}" alt="{{ $heroProduct->name }}"
                                    class="mx-auto h-64 sm:h-80 w-auto object-contain drop-shadow-2xl group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div
                                    class="mx-auto w-44 sm:w-56 h-64 sm:h-80 rounded-[40px] bg-gradient-to-b {{ $heroProduct->gradient_class ?? 'from-emerald-700 to-emerald-900' }}">
                                </div>
                            @endif

                            {{-- Info card --}}
                            <div class="mt-5 bg-white/95 backdrop-blur rounded-2xl px-6 py-4 shadow-xl text-center">
                                <h3 class="font-serif text-xl text-[#064E3B]">{{ $heroProduct->name }}</h3>
                                <p class="text-xs text-gray-400 mt-1">{{ $heroProduct->fragrance_family }}</p>
                            </div>
                        </a>

                        {{-- Mini cards scroll (tablet) --}}
                        @if(isset($heroCards) && count($heroCards))
                            <div class="mt-5 flex gap-3 overflow-x-auto pb-2 scrollbar-hide sm:justify-center">
                                @foreach($heroCards->take(4) as $card)
                                    <a href="{{ route('product.show', $card->slug) }}"
                                        class="flex-shrink-0 w-28 bg-white/15 backdrop-blur rounded-2xl overflow-hidden hover:bg-white/25 transition-colors">
                                        @if($card->publicImageUrl())
                                            <img src="{{ $card->publicImageUrl() }}" alt="{{ $card->name }}"
                                                class="w-full h-20 object-cover">
                                        @else
                                            <div
                                                class="w-full h-20 bg-gradient-to-b {{ $card->gradient_class ?? 'from-emerald-700 to-emerald-900' }}">
                                            </div>
                                        @endif
                                        <div class="p-2 text-center">
                                            <div class="text-white text-xs font-medium truncate">{{ $card->name }}</div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                    </div>

            </div>

            {{-- ── DESKTOP (lg+): Full layout dengan 4 kartu sisi ── --}}
            <div class="hidden lg:flex items-center justify-center">

                <div class="relative w-[760px] xl:w-[860px] h-[640px] xl:h-[720px]">

                    {{-- AI Badge --}}
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 z-40">
                        <div class="bg-white rounded-full shadow-xl px-6 py-3">
                            <span class="text-sm font-medium text-[#0F766E]">✨ AI Recommendation</span>
                        </div>
                    </div>

                    {{-- Hero Product — center --}}
                    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-30">
                        <a href="{{ route('product.show', $heroProduct->slug) }}" class="group block">

                            @if($heroProduct->publicImageUrl())
                                <img src="{{ $heroProduct->publicImageUrl() }}" alt="{{ $heroProduct->name }}"
                                    class="h-[480px] xl:h-[540px] w-auto object-contain drop-shadow-2xl
                                                    transition-all duration-700 group-hover:scale-105 group-hover:rotate-1">
                            @else
                                <div
                                    class="w-[200px] h-[480px] rounded-[50px] bg-gradient-to-b {{ $heroProduct->gradient_class ?? 'from-emerald-700 to-emerald-900' }}">
                                </div>
                            @endif

                        </a>
                    </div>

                    {{-- Hero Product Info --}}
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-40 w-max">
                        <div
                            class="bg-white/95 backdrop-blur rounded-2xl xl:rounded-3xl px-8 py-4 shadow-2xl text-center">
                            <h3 class="font-serif text-2xl xl:text-3xl text-[#064E3B]">{{ $heroProduct->name }}</h3>
                            <p class="mt-1 text-sm text-gray-400">{{ $heroProduct->fragrance_family }}</p>
                        </div>
                    </div>

                    {{-- ── 4 SIDE CARDS ── --}}

                    {{-- Card 1 — top left --}}
                    @if(isset($heroCards[0]))
                        <a href="{{ route('product.show', $heroCards[0]->slug) }}"
                            class="group absolute top-16 left-0 z-20">
                            <div
                                class="w-[155px] xl:w-[170px] rounded-3xl overflow-hidden bg-white shadow-xl hover:-translate-y-3 transition-all duration-500">
                                <div class="aspect-[3/4] relative">
                                    @if($heroCards[0]->publicImageUrl())
                                        <img src="{{ $heroCards[0]->publicImageUrl() }}"
                                            alt="{{ $heroCards[0]->name }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                    @else
                                        <div
                                            class="w-full h-full bg-gradient-to-b {{ $heroCards[0]->gradient_class ?? 'from-emerald-700 to-emerald-900' }}">
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/5 to-transparent">
                                    </div>
                                    <div class="absolute bottom-0 p-3 w-full">
                                        <div class="bg-white rounded-xl p-2.5">
                                            <div class="font-serif text-base text-[#064E3B] leading-tight">
                                                {{ $heroCards[0]->name }}</div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">
                                                {{ $heroCards[0]->fragrance_family }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endif

                    {{-- Card 2 — top right --}}
                    @if(isset($heroCards[1]))
                        <a href="{{ route('product.show', $heroCards[1]->slug) }}"
                            class="group absolute top-16 right-0 z-20">
                            <div
                                class="w-[155px] xl:w-[170px] rounded-3xl overflow-hidden bg-white shadow-xl hover:-translate-y-3 transition-all duration-500">
                                <div class="aspect-[3/4] relative">
                                    @if($heroCards[1]->publicImageUrl())
                                        <img src="{{ $heroCards[1]->publicImageUrl() }}"
                                            alt="{{ $heroCards[1]->name }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                    @else
                                        <div
                                            class="w-full h-full bg-gradient-to-b {{ $heroCards[1]->gradient_class ?? 'from-pink-700 to-purple-800' }}">
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/5 to-transparent">
                                    </div>
                                    <div class="absolute bottom-0 p-3 w-full">
                                        <div class="bg-white rounded-xl p-2.5">
                                            <div class="font-serif text-base text-[#064E3B] leading-tight">
                                                {{ $heroCards[1]->name }}</div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">
                                                {{ $heroCards[1]->fragrance_family }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endif

                    {{-- Card 3 — bottom left --}}
                    @if(isset($heroCards[2]))
                        <a href="{{ route('product.show', $heroCards[2]->slug) }}"
                            class="group absolute bottom-16 left-0 z-20">
                            <div
                                class="w-[155px] xl:w-[170px] rounded-3xl overflow-hidden bg-white shadow-xl hover:-translate-y-3 transition-all duration-500">
                                <div class="aspect-[3/4] relative">
                                    @if($heroCards[2]->publicImageUrl())
                                        <img src="{{ $heroCards[2]->publicImageUrl() }}"
                                            alt="{{ $heroCards[2]->name }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                    @else
                                        <div
                                            class="w-full h-full bg-gradient-to-b {{ $heroCards[2]->gradient_class ?? 'from-amber-600 to-yellow-800' }}">
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/5 to-transparent">
                                    </div>
                                    <div class="absolute bottom-0 p-3 w-full">
                                        <div class="bg-white rounded-xl p-2.5">
                                            <div class="font-serif text-base text-[#064E3B] leading-tight">
                                                {{ $heroCards[2]->name }}</div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">
                                                {{ $heroCards[2]->fragrance_family }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endif

                    {{-- Card 4 — bottom right --}}
                    @if(isset($heroCards[3]))
                        <a href="{{ route('product.show', $heroCards[3]->slug) }}"
                            class="group absolute bottom-16 right-0 z-20">
                            <div
                                class="w-[155px] xl:w-[170px] rounded-3xl overflow-hidden bg-white shadow-xl hover:-translate-y-3 transition-all duration-500">
                                <div class="aspect-[3/4] relative">
                                    @if($heroCards[3]->publicImageUrl())
                                        <img src="{{ $heroCards[3]->publicImageUrl() }}"
                                            alt="{{ $heroCards[3]->name }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                    @else
                                        <div
                                            class="w-full h-full bg-gradient-to-b {{ $heroCards[3]->gradient_class ?? 'from-cyan-800 to-blue-900' }}">
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/5 to-transparent">
                                    </div>
                                    <div class="absolute bottom-0 p-3 w-full">
                                        <div class="bg-white rounded-xl p-2.5">
                                            <div class="font-serif text-base text-[#064E3B] leading-tight">
                                                {{ $heroCards[3]->name }}</div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">
                                                {{ $heroCards[3]->fragrance_family }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endif

                </div>{{-- /relative container --}}

            </div>{{-- /hidden lg:flex --}}

        </div>{{-- /col right --}}

    </div>{{-- /grid --}}

    </div>

</section>