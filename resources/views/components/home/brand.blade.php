<section class="relative bg-white py-28 overflow-hidden">

    <div class="absolute top-0 right-0 w-72 h-72 bg-[#D4AF37]/5 rounded-full blur-[120px]"></div>

    <div class="max-w-[1280px] mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-24 items-center">

            {{-- LEFT --}}

            <div>

                <span
                    class="inline-flex items-center rounded-full border border-[#0F766E]/20 bg-[#0F766E]/5 px-5 py-2 text-sm font-medium text-[#0F766E]">

                    Tentang Penahero

                </span>

                <h2 class="mt-8 font-serif text-5xl lg:text-6xl leading-tight text-[#064E3B]">

                    Is not a
                    <span class="text-[#D4AF37]">
                        Parfume,
                    </span>

                    It's You!
                </h2>

                <p class="mt-8 text-gray-600 leading-8 text-lg">

                    Penahero merupakan parfum lokal premium asal Semarang yang
                    menghadirkan pengalaman memilih parfum secara lebih personal.
                    Setiap koleksi dirancang tidak hanya berdasarkan karakter
                    aroma, tetapi juga filosofi, suasana, dan momen yang ingin
                    diwujudkan dalam setiap penggunaan.

                </p>

                <p class="mt-6 text-gray-600 leading-8 text-lg">

                    Melalui teknologi Artificial Intelligence berbasis
                    Retrieval-Augmented Generation (RAG), Penahero membantu
                    pengguna menemukan parfum yang paling sesuai berdasarkan
                    preferensi aroma dan karakter masing-masing.

                </p>

                <div class="grid grid-cols-3 gap-5 mt-12">

                    <div class="rounded-3xl border border-gray-100 p-6">

                        <div class="text-3xl mb-4">🕌</div>

                        <h4 class="font-semibold text-[#064E3B]">

                            Prayer Edition

                        </h4>

                        <p class="mt-2 text-sm text-gray-500">

                            Terinspirasi dari lima waktu shalat.

                        </p>

                    </div>

                    <div class="rounded-3xl border border-gray-100 p-6">

                        <div class="text-3xl mb-4">✨</div>

                        <h4 class="font-semibold text-[#064E3B]">

                            Signature

                        </h4>

                        <p class="mt-2 text-sm text-gray-500">

                            Aroma modern untuk berbagai karakter.

                        </p>

                    </div>

                    <div class="rounded-3xl border border-gray-100 p-6">

                        <div class="text-3xl mb-4">👃</div>

                        <h4 class="font-semibold text-[#064E3B]">

                            Nose Never Lies

                        </h4>

                        <p class="mt-2 text-sm text-gray-500">

                            Nyaman, elegan, dan sesuai karakter.

                        </p>

                    </div>

                </div>

            </div>

            {{-- RIGHT --}}

            <div class="relative flex justify-center items-center min-h-[720px] overflow-visible">

                {{-- Glow --}}
                <div class="absolute w-[520px] h-[520px] rounded-full bg-[#0F766E]/10 blur-[130px]"></div>

                {{-- ================= PRAYER ================= --}}
                @if($aboutPrayer)

                    @if($aboutPrayer->publicImageUrl())
                        <img src="{{ $aboutPrayer->publicImageUrl() }}" alt="{{ $aboutPrayer->name }}"
                        class="absolute left-6 top-1/2 -translate-y-1/2 z-30 w-64 rounded-[40px] bg-white p-5 rotate-[-16deg] shadow-[0_35px_70px_rgba(0,0,0,.18)] transition-all duration-700 hover:rotate-[-6deg] hover:-translate-y-[58%] hover:scale-105">
                    @endif

                    <div class="absolute right-16 top-72 z-40 w-56 rounded-3xl bg-white/80 backdrop-blur-xl p-5 shadow-xl">

                        <p class="text-xs uppercase tracking-[.25em] text-gray-400">
                            Prayer Edition
                        </p>

                        <h3 class="mt-2 font-serif text-2xl text-[#064E3B]">
                            {{ $aboutPrayer->name }}
                        </h3>

                        <span class="mt-3 inline-block rounded-full bg-[#0F766E]/10 px-3 py-1 text-xs text-[#0F766E]">
                            {{ $aboutPrayer->fragrance_family }}
                        </span>

                    </div>

                @endif


                {{-- ================= SIGNATURE ================= --}}
                @if($aboutSignature)

                    @if($aboutSignature->publicImageUrl())
                        <img src="{{ $aboutSignature->publicImageUrl() }}" alt="{{ $aboutSignature->name }}"
                        class="absolute left-1/2 bottom-0 -translate-x-1/2 z-20 w-64 rounded-[40px] bg-white p-5 rotate-[9deg] shadow-[0_35px_70px_rgba(0,0,0,.18)] transition-all duration-700 hover:rotate-0 hover:scale-105">
                    @endif

                    <div
                        class="absolute left-1/2 bottom-10 translate-x-14 z-40 w-56 rounded-3xl bg-white/80 backdrop-blur-xl p-5 shadow-xl">


                        <p class="text-xs uppercase tracking-[.25em] text-gray-400">
                            Signature
                        </p>

                        <h3 class="mt-2 font-serif text-2xl text-[#064E3B]">
                            {{ $aboutSignature->name }}
                        </h3>

                        <span class="mt-3 inline-block rounded-full bg-[#D4AF37]/15 px-3 py-1 text-xs text-[#8B7300]">
                            {{ $aboutSignature->fragrance_family }}
                        </span>

                    </div>

                @endif


                {{-- ================= NOSE NEVER LIE ================= --}}
                @if($aboutNoseNeverLie)

                    @if($aboutNoseNeverLie->publicImageUrl())
                        <img src="{{ $aboutNoseNeverLie->publicImageUrl() }}" alt="{{ $aboutNoseNeverLie->name }}"
                        class="absolute
                                            right-4
                                            top-8
                                            z-30
                                            w-64
                                            rounded-[40px]
                                            bg-white
                                            p-5
                                            rotate-[14deg]
                                            shadow-[0_35px_70px_rgba(0,0,0,.18)]
                                            transition-all
                                            duration-700
                                            hover:rotate-[5deg]
                                            hover:scale-105">
                    @endif

                    <div class="absolute

                                             left-16
                                            top-24
                                            z-40
                                            w-56
                                            rounded-3xl
                                            bg-white/80
                                            backdrop-blur-xl
                                            p-5
                                            shadow-xl">

                        <p class="text-xs uppercase tracking-[.25em] text-gray-400">
                            Nose Never Lie
                        </p>

                        <h3 class="mt-2 font-serif text-2xl text-[#064E3B]">
                            {{ $aboutNoseNeverLie->name }}
                        </h3>

                        <span class="mt-3 inline-block rounded-full bg-[#D4AF37]/15 px-3 py-1 text-xs text-[#8B7300]">
                            {{ $aboutNoseNeverLie->fragrance_family }}
                        </span>

                    </div>

                @endif

            </div>



        </div>

    </div>

    </div>

</section>