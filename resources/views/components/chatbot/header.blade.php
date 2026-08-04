{{-- Top Bar --}}
<header class="flex items-center justify-between px-6 py-4 max-w-[900px] mx-auto w-full">
  <a href="{{ route('home') }}" class="flex-shrink-0">
    <img src="{{ asset('images/logo.png') }}" class="h-10 sm:h-11 w-auto" alt="Penahero">
  </a>
  <a href="{{ route('home') }}"
    class="flex items-center gap-2 text-sm text-gray-600 hover:text-gray-800 transition-colors px-3 py-1.5 rounded-full bg-white/20 hover:bg-white/40">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
    </svg>
    Kembali ke Beranda
  </a>

</header>