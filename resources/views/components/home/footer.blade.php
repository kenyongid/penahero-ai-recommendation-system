{{-- ================= FOOTER ================= --}}
<footer class="bg-[#064E3B] text-white">
    <div class="max-w-[1280px] mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
            {{-- Brand --}}
            <div class="md:col-span-2">
                <img src="{{ asset('images/logo.png') }}" class="h-28 w-auto mb-5" alt="Penahero">
                <p class="mt-5 max-w-md text-sm leading-7 text-white/70">
                    Penahero merupakan parfum lokal premium bernuansa Islami dari
                    Semarang yang menghadirkan pengalaman memilih parfum melalui
                    konsultasi berbasis Artificial Intelligence menggunakan
                    Retrieval-Augmented Generation (RAG).
                </p>
                <div class="flex items-center gap-3 mt-8">
                    <a href="https://tiktok.com/@penahero"target="_blank"aria-label="TikTok"class="group w-11 h-11 rounded-full border border-white/20 flex items-center justify-center transition-all duration-300 hover:border-[#D4AF37] hover:bg-[#D4AF37]/10 hover:-translate-y-1">
                                <i class="bi bi-tiktok text-lg text-white/70 group-hover:text-[#D4AF37]"></i>
                    </a>
                    <a href="https://instagram.com/penahero"target="_blank"aria-label="Instagram"class="group w-11 h-11 rounded-full border border-white/20 flex items-center justify-center transition-all duration-300 hover:border-[#D4AF37] hover:bg-[#D4AF37]/10 hover:-translate-y-1">
                           <i class="bi bi-instagram text-lg text-white/70 group-hover:text-[#D4AF37]"></i>
                    </a>
                    <a href="https://wa.me/6281234567890"target="_blank"aria-label="WhatsApp"class="group w-11 h-11 rounded-full border border-white/20 flex items-center justify-center transition-all duration-300 hover:border-[#D4AF37] hover:bg-[#D4AF37]/10 hover:-translate-y-1">
                        <i class="bi bi-whatsapp text-lg text-white/70 group-hover:text-[#D4AF37]"></i>

                    </a>
                </div>
            </div>

            {{-- Navigation --}}
            <div>

                <h3 class="font-serif text-xl text-white mb-5">
                    Jelajahi
                </h3>

                <ul class="space-y-3 text-sm text-white/70">

                    <li>
                        <a href="{{ route('home') }}"
                           class="hover:text-[#D4AF37] transition">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('catalog') }}"
                           class="hover:text-[#D4AF37] transition">
                            Katalog Parfum
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('chatbot') }}"
                           class="hover:text-[#D4AF37] transition">
                            Konsultasi AI
                        </a>
                    </li>

                </ul>

            </div>

            {{-- Contact --}}
            <div>

                <h3 class="font-serif text-xl text-white mb-5">
                    Kontak
                </h3>

                <ul class="space-y-3 text-sm text-white/70">

                    <li>
                        📍 Semarang, Jawa Tengah
                    </li>

                    <li>
                        ✉ hello@penahero.id
                    </li>

                    <li>
                        ☎ +62 812-3456-7890
                    </li>

                </ul>

            </div>

        </div>

    </div>

    {{-- Bottom --}}
    <div class="border-t border-white/10">

        <div class="max-w-[1280px] mx-auto px-6 py-6 flex flex-col md:flex-row justify-between items-center gap-3">

            <p class="text-xs text-white/60">
                © {{ date('Y') }} Penahero. All Rights Reserved.
            </p>

            <p class="text-xs text-white/40">
                Built with Laravel • AI Recommendation • Retrieval-Augmented Generation (RAG)
            </p>

        </div>

    </div>

</footer>

