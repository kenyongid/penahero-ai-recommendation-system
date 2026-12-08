<section class="py-32 bg-white">

    <div class="max-w-[1280px] mx-auto px-6">
        {{-- Heading --}}
        <div class="text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center rounded-full bg-[#D4AF37]/15 text-[#8B7300] px-5 py-2 text-sm font-medium">
                Best Seller
            </span>

            <h2 class="mt-8 font-serif text-5xl lg:text-6xl text-[#064E3B] leading-tight">
                Parfum Favorit
                <span class="text-[#D4AF37]">
                   Pelanggan
                </span>
            </h2>
            <p class="mt-6 text-lg text-gray-500 leading-8">
                Beberapa parfum yang paling banyak direkomendasikan dan
                menjadi pilihan pelanggan Penahero.
            </p>
        </div>

        {{-- Cards --}}
        <div class="grid lg:grid-cols-3 gap-10 mt-20">
            @foreach($bestSellerProducts as $product)
                <a href="{{ route('product.show', $product->slug) }}" class="group">
                    <div class="relative overflow-hidden rounded-[36px] bg-white border border-gray-100 shadow-sm hover:shadow-2xl transition duration-500">
                        {{-- Badge --}}
                        <div class="absolute top-6 left-6 z-20 rounded-full bg-[#D4AF37] px-4 py-1 text-xs font-semibold text-[#064E3B]">
                            ★ Best Seller
                        </div>
                        {{-- Image --}}
                        <div class="relative aspect-[4/5] bg-gradient-to-b {{ $product->gradient_class }} flex items-center justify-center">
                            @if($product->publicImageUrl())
                                <img src="{{ $product->publicImageUrl() }}"
                                class="h-72 object-contain transition duration-500 group-hover:scale-110">
                            @endif

                        </div>

                        {{-- Body --}}
                        <div class="p-8">

                            <div class="flex items-center justify-between">

                                <div>

                                    <h3 class="font-serif text-3xl text-[#064E3B]">

                                        {{ $product->name }}

                                    </h3>

                                    <span
                                        class="inline-flex mt-3 rounded-full bg-emerald-50 px-3 py-1 text-xs text-[#0F766E]">

                                        {{ $product->fragrance_family }}

                                    </span>

                                </div>

                                <div class="text-right">

                                    <div class="text-[#D4AF37] text-lg">

                                        ★★★★★

                                    </div>

                                    <div class="text-xs text-gray-400">

                                        AI Match

                                    </div>

                                </div>

                            </div>

                            <p class="mt-6 text-gray-500 leading-7">

                                {{ Str::limit($product->description, 120) }}

                            </p>

                            <div class="mt-8 flex items-center justify-between">

                                <span class="font-semibold text-[#064E3B]">

                                    {{ $product->formattedPrice() }}

                                </span>

                                <span class="text-[#0F766E] font-medium">

                                    Lihat Detail →

                                </span>

                            </div>

                        </div>

                    </div>

                </a>

            @endforeach

        </div>

    </div>

</section>