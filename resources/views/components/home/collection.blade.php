<section class="py-32 bg-[#F8FAF9] overflow-hidden">

    <div class="max-w-[1280px] mx-auto px-6">

        {{-- ================= HEADER ================= --}}

        <div class="text-center max-w-3xl mx-auto">

            <span
                class="inline-flex items-center rounded-full bg-[#0F766E]/10 text-[#0F766E] px-5 py-2 text-sm font-medium">

                Koleksi Unggulan

            </span>

            <h2 class="mt-8 font-serif text-5xl lg:text-6xl leading-tight text-[#064E3B]">

                Temukan Koleksi
                Parfum
                <span class="text-[#D4AF37]">

                    Penahero

                </span>

            </h2>

            <p class="mt-8 text-lg text-gray-500 leading-8">

                Setiap parfum dirancang dengan karakter aroma dan filosofi
                yang berbeda untuk menemani berbagai aktivitas serta
                momen penting dalam kehidupan.

            </p>

        </div>

        {{-- ====================================================== --}}
        {{-- Prayer Edition --}}
        {{-- ====================================================== --}}

        <div class="mt-24 flex items-center justify-between">

            <div>

                <h3 class="font-serif text-4xl text-[#064E3B]">

                    Prayer Edition

                </h3>

                <p class="text-gray-500 mt-2">

                    Terinspirasi dari lima waktu shalat.

                </p>

            </div>

            <a href="{{ route('catalog') }}" class="text-[#0F766E] font-medium hover:underline">

                Lihat Semua →

            </a>

        </div>

        <div class="mt-10 grid lg:grid-cols-5 md:grid-cols-3 sm:grid-cols-2 gap-8">

            @foreach($prayerProducts as $product)

                <a href="{{ route('product.show', $product->slug) }}" class="group">

                    <div
                        class="bg-white rounded-[28px] p-6 border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-500">

                        <div
                            class="aspect-[3/4] rounded-2xl bg-gradient-to-b {{ $product->gradient_class }} flex items-center justify-center">

                            @if($product->publicImageUrl())
                                <img src="{{ $product->publicImageUrl() }}"
                                class="h-52 object-contain group-hover:scale-110 transition duration-500">
                            @endif

                        </div>

                        <div class="mt-6">

                            <span class="text-xs uppercase tracking-widest text-[#D4AF37]">

                                Prayer Edition

                            </span>

                            <h4 class="font-serif text-2xl mt-2 text-[#064E3B]">

                                {{ $product->name }}

                            </h4>

                            <span class="inline-flex mt-3 rounded-full bg-emerald-50 text-[#0F766E] px-3 py-1 text-xs">

                                {{ $product->fragrance_family }}

                            </span>

                            <p class="mt-4 text-sm text-gray-500 line-clamp-2">

                                {{ $product->description }}

                            </p>

                        </div>

                    </div>

                </a>

            @endforeach

        </div>

        {{-- ====================================================== --}}
        {{-- Signature --}}
        {{-- ====================================================== --}}

        <div class="mt-32 flex items-center justify-between">

            <div>

                <h3 class="font-serif text-4xl text-[#064E3B]">

                    Signature Collection

                </h3>

                <p class="text-gray-500 mt-2">

                    Elegan, modern, dan penuh karakter.

                </p>

            </div>

        </div>

        <div class="mt-10 grid lg:grid-cols-5 md:grid-cols-3 sm:grid-cols-2 gap-8">

            @foreach($signatureProducts as $product)

                <a href="{{ route('product.show', $product->slug) }}" class="group">

                    <div
                        class="bg-white rounded-[28px] p-6 border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-500">

                        <div
                            class="aspect-[3/4] rounded-2xl bg-gradient-to-b {{ $product->gradient_class }} flex items-center justify-center">

                            @if($product->publicImageUrl())
                                <img src="{{ $product->publicImageUrl() }}"
                                class="h-52 object-contain group-hover:scale-110 transition duration-500">
                            @endif

                        </div>

                        <div class="mt-6">

                            <span class="text-xs uppercase tracking-widest text-[#D4AF37]">

                                Signature

                            </span>

                            <h4 class="font-serif text-2xl mt-2 text-[#064E3B]">

                                {{ $product->name }}

                            </h4>

                            <span class="inline-flex mt-3 rounded-full bg-emerald-50 text-[#0F766E] px-3 py-1 text-xs">

                                {{ $product->fragrance_family }}

                            </span>

                            <p class="mt-4 text-sm text-gray-500 line-clamp-2">

                                {{ $product->description }}

                            </p>

                        </div>

                    </div>

                </a>

            @endforeach

        </div>
        {{-- ====================================================== --}}
        {{-- Nose Never Lie --}}
        {{-- ====================================================== --}}

        <div class="mt-32 flex items-center justify-between">

            <div>

                <h3 class="font-serif text-4xl text-[#064E3B]">

                    Nose Never Lie

                </h3>

                <p class="text-gray-500 mt-2">

                    Kalem, Karismatik, dan Dewasa.

                </p>

            </div>

        </div>

        <div class="mt-10 grid lg:grid-cols-5 md:grid-cols-3 sm:grid-cols-2 gap-8">

            @foreach($noseProducts as $product)

                <a href="{{ route('product.show', $product->slug) }}" class="group">

                    <div
                        class="bg-white rounded-[28px] p-6 border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-500">

                        <div
                            class="aspect-[3/4] rounded-2xl bg-gradient-to-b {{ $product->gradient_class }} flex items-center justify-center">

                            @if($product->publicImageUrl())
                                <img src="{{ $product->publicImageUrl() }}"
                                class="h-52 object-contain group-hover:scale-110 transition duration-500">
                            @endif

                        </div>

                        <div class="mt-6">

                            <span class="text-xs uppercase tracking-widest text-[#D4AF37]">

                                Nose Never Lie

                            </span>

                            <h4 class="font-serif text-2xl mt-2 text-[#064E3B]">

                                {{ $product->name }}

                            </h4>

                            <span class="inline-flex mt-3 rounded-full bg-emerald-50 text-[#0F766E] px-3 py-1 text-xs">

                                {{ $product->fragrance_family }}

                            </span>

                            <p class="mt-4 text-sm text-gray-500 line-clamp-2">

                                {{ $product->description }}

                            </p>

                        </div>

                    </div>

                </a>

            @endforeach

        </div>

    </div>

</section>