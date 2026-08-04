

<div x-data="{ open: false }">

    {{-- ── BACKDROP: klik di luar = tutup menu ── --}}
    <div
        x-show="open"
        x-cloak
        @click="open = false"
        class="fixed inset-0 z-40 bg-black/5 backdrop-blur-[1px]">
    </div>

    {{-- ── NAVBAR ── --}}
    <header class="fixed top-3 left-0 right-0 z-50">

        <div class="max-w-7xl mx-auto px-4 sm:px-6">

            <nav
                class="bg-white/95 backdrop-blur-xl border border-gray-100 shadow-lg transition-all duration-300"
                :class="open ? 'rounded-[28px]' : 'rounded-full'">

                {{-- Top bar --}}
                <div class="flex items-center justify-between h-16 px-5">

                    {{-- Logo --}}
                    <a href="{{ route('home') }}" class="flex-shrink-0">
                        <img src="{{ asset('images/logo.png') }}"
                             class="h-10 sm:h-11 w-auto"
                             alt="Penahero">
                    </a>

                    {{-- Desktop links --}}
                    <div class="hidden md:flex items-center gap-8">
                        <a href="{{ route('home') }}"
                           class="text-sm transition-colors {{ request()->routeIs('home') ? 'text-[#0F766E] font-semibold' : 'text-gray-500 hover:text-[#064E3B]' }}">
                            Beranda
                        </a>
                        <a href="{{ route('catalog') }}"
                           class="text-sm transition-colors {{ request()->routeIs('catalog') ? 'text-[#0F766E] font-semibold' : 'text-gray-500 hover:text-[#064E3B]' }}">
                            Katalog
                        </a>
                        <a href="{{ route('chatbot') }}"
                           class="text-sm transition-colors {{ request()->routeIs('chatbot') ? 'text-[#0F766E] font-semibold' : 'text-gray-500 hover:text-[#064E3B]' }}">
                            Chatbot AI
                        </a>
                    </div>

                    {{-- Desktop CTA --}}
                    <a href="{{ route('chatbot') }}"
                       class="hidden md:flex items-center gap-2 rounded-full bg-[#0F766E] px-5 py-2.5
                              text-sm font-medium text-white hover:bg-[#064E3B] transition-colors">
                        ✨ Konsultasi AI
                    </a>

                    {{-- Hamburger button --}}
                    <button
                        type="button"
                        @click.stop="open = !open"
                        class="md:hidden flex items-center justify-center w-10 h-10 rounded-full
                               hover:bg-gray-100 transition-colors">

                        <svg x-show="!open"
                             class="w-5 h-5 text-gray-600"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>

                        <svg x-show="open"
                             x-cloak
                             class="w-5 h-5 text-gray-600"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>

                    </button>

                </div>

                {{-- Mobile dropdown --}}
                <div
                    x-show="open"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="md:hidden border-t border-gray-100 px-4 pt-2 pb-4">

                    <div class="flex flex-col gap-1">

                        <a href="{{ route('home') }}"
                           @click="open = false"
                           class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-colors
                                  {{ request()->routeIs('home')
                                     ? 'bg-emerald-50 text-[#0F766E]'
                                     : 'text-gray-600 hover:bg-gray-50' }}">
                            <span class="text-base">🏠</span>
                            Beranda
                        </a>

                        <a href="{{ route('catalog') }}"
                           @click="open = false"
                           class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-colors
                                  {{ request()->routeIs('catalog')
                                     ? 'bg-emerald-50 text-[#0F766E]'
                                     : 'text-gray-600 hover:bg-gray-50' }}">
                            <span class="text-base">🌿</span>
                            Katalog
                        </a>

                        <a href="{{ route('chatbot') }}"
                           @click="open = false"
                           class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-colors
                                  {{ request()->routeIs('chatbot')
                                     ? 'bg-emerald-50 text-[#0F766E]'
                                     : 'text-gray-600 hover:bg-gray-50' }}">
                            <span class="text-base">✨</span>
                            Chatbot AI
                        </a>

                        <div class="pt-2 mt-1 border-t border-gray-100">
                            <a href="{{ route('chatbot') }}"
                               @click="open = false"
                               class="flex items-center justify-center gap-2 w-full rounded-2xl
                                      bg-[#0F766E] px-5 py-3.5 text-sm font-medium text-white
                                      hover:bg-[#064E3B] transition-colors">
                                ✨ Mulai Konsultasi AI
                            </a>
                        </div>

                    </div>

                </div>

            </nav>

        </div>

    </header>

</div>

{{-- Spacer agar konten tidak tertutup navbar --}}
<div class="h-[76px]"></div>