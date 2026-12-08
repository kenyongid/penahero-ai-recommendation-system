<section class="relative bg-[#064E3B] py-32 overflow-hidden">

    {{-- Background Glow --}}
    <div class="absolute top-0 left-0 w-96 h-96 bg-[#D4AF37]/10 rounded-full blur-[150px]"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-[150px]"></div>

    <div class="max-w-[1280px] mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-24 items-center">

            {{-- LEFT CONTENT --}}
            <div>

                <span
                    class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-5 py-2 text-sm font-medium text-white">

                    Artificial Intelligence Recommendation

                </span>

                <h2 class="mt-8 font-serif text-5xl lg:text-6xl leading-tight text-white">

                    AI Membantu
                    <span class="text-[#D4AF37]">

                        Menemukan

                    </span>

                    Aroma yang
                    Tepat.

                </h2>

                <p class="mt-8 text-lg leading-8 text-white/70">

                    Ceritakan suasana hati, karakter, aktivitas,
                    atau aroma favoritmu. Sistem akan mencari
                    informasi paling relevan dari basis pengetahuan
                    Penahero menggunakan Retrieval-Augmented Generation
                    (RAG), kemudian menghasilkan rekomendasi parfum
                    yang sesuai.

                </p>

                {{-- Timeline --}}

                <div class="mt-14 space-y-8">

                    {{-- Step 1 --}}
                    <div class="flex gap-5">

                        <div
                            class="w-14 h-14 rounded-full bg-[#D4AF37] text-[#064E3B] flex items-center justify-center font-bold text-xl">

                            1

                        </div>

                        <div>

                            <h4 class="text-white text-xl font-semibold">

                                Ceritakan Preferensimu

                            </h4>

                            <p class="mt-2 text-white/60">

                                Masukkan aroma favorit, aktivitas,
                                ataupun suasana yang diinginkan.

                            </p>

                        </div>

                    </div>

                    {{-- Step 2 --}}
                    <div class="flex gap-5">

                        <div
                            class="w-14 h-14 rounded-full bg-[#D4AF37] text-[#064E3B] flex items-center justify-center font-bold text-xl">

                            2

                        </div>

                        <div>

                            <h4 class="text-white text-xl font-semibold">

                                AI Melakukan Retrieval

                            </h4>

                            <p class="mt-2 text-white/60">

                                AI mencari informasi parfum yang
                                paling relevan dari Knowledge Base
                                Penahero menggunakan ChromaDB.

                            </p>

                        </div>

                    </div>

                    {{-- Step 3 --}}
                    <div class="flex gap-5">

                        <div
                            class="w-14 h-14 rounded-full bg-[#D4AF37] text-[#064E3B] flex items-center justify-center font-bold text-xl">

                            3

                        </div>

                        <div>

                            <h4 class="text-white text-xl font-semibold">

                                Dapatkan Rekomendasi

                            </h4>

                            <p class="mt-2 text-white/60">

                                AI menghasilkan rekomendasi parfum
                                beserta alasan mengapa parfum tersebut
                                cocok dengan preferensimu.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            {{-- RIGHT MOCKUP CHAT --}}
            <div class="relative flex justify-center">

                <div class="relative bg-white rounded-[32px] shadow-2xl w-full max-w-lg overflow-hidden">

                    {{-- Header --}}
                    <div class="flex items-center justify-between px-6 py-5 border-b">

                        <div>

                            <h3 class="font-semibold text-[#064E3B]">

                                Penahero AI

                            </h3>

                            <p class="text-xs text-gray-400">

                                Online

                            </p>

                        </div>

                        <div class="w-3 h-3 rounded-full bg-green-500"></div>

                    </div>

                    {{-- Chat --}}

                    <div class="space-y-6 p-6 bg-gray-50">

                        {{-- User --}}
                        <div class="flex justify-end">

                            <div class="bg-[#0F766E] text-white rounded-3xl rounded-br-md px-5 py-4 max-w-xs">

                                Saya suka aroma fresh,
                                maskulin, dan cocok
                                dipakai setiap hari.

                            </div>

                        </div>

                        {{-- AI --}}
                        <div class="flex">

                            <div class="bg-white rounded-3xl rounded-bl-md shadow p-5 max-w-sm">

                                Berdasarkan preferensimu,
                                saya merekomendasikan
                                parfum berikut.

                                <div class="mt-5 rounded-2xl border border-gray-100 p-4">

                                    <div class="flex gap-4">

                                        @if($aiRecommendation && $aiRecommendation->publicImageUrl())

                                            <img src="{{ $aiRecommendation->publicImageUrl() }}"
                                                alt="{{ $aiRecommendation->name }}"
                                                class="w-16 h-24 object-contain transition duration-500 hover:scale-105">

                                        @endif

                                        <div>

                                            <div class="font-serif text-xl text-[#064E3B]">

                                                Fajr

                                            </div>

                                            <span
                                                class="inline-block mt-1 bg-emerald-50 text-[#0F766E] text-xs px-3 py-1 rounded-full">

                                                Fresh Citrus

                                            </span>

                                            <p class="mt-3 text-sm text-gray-500">

                                                Cocok untuk aktivitas
                                                harian dengan aroma
                                                segar dan ringan.

                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- Input --}}

                    <div class="border-t bg-white px-6 py-5">

                        <div class="flex rounded-full border border-gray-200 overflow-hidden">

                            <input type="text" placeholder="Tulis pesan..." class="flex-1 px-5 py-3 outline-none">

                            <button class="bg-[#0F766E] text-white px-7">

                                Kirim

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>