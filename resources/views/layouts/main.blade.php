<!doctype html>
<html lang="id">
<head>
    @include('layouts.favicon')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Parfum') | Penahero</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}">
    @stack('styles')
</head>
<body class="storefront shop-page">
    <a class="skip-link" href="#isi">Lewati ke konten</a>
    <header class="shop-header">
        <div class="shop-shell shop-nav">
            <a class="brand-logo" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="Penahero"></a>
            <nav aria-label="Navigasi toko">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                <a href="{{ route('catalog') }}" @if(request()->routeIs('catalog', 'product.*')) aria-current="page" @endif>Koleksi</a>
                <a href="{{ route('chatbot') }}">Konsultasi</a>
                <a href="{{ route('orders.history') }}" @if(request()->routeIs('orders.*', 'checkout.confirmation')) aria-current="page" @endif>Pesanan</a>
            </nav>
            @php($cartCount = array_sum(session('cart', [])))
            <a class="bag-link" href="{{ route('cart') }}" aria-label="Keranjang{{ $cartCount ? ', '.$cartCount.' produk' : '' }}" title="Keranjang">
                <svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.55" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 8.5h14l1.5 12h-17zM9 10V6a3 3 0 0 1 6 0v4"/>
                </svg>
                @if($cartCount)
                    <span class="bag-count" aria-hidden="true">{{ $cartCount }}</span>
                @endif
            </a>
        </div>
    </header>
    <main id="isi">
        @yield('content')
    </main>
    <footer class="shop-footer">
        <div class="shop-shell footer-inner">
            <a class="brand-logo" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="Penahero"></a>
            <nav aria-label="Tautan toko">
                <a href="{{ route('catalog') }}">Koleksi parfum</a>
                <a href="{{ route('chatbot') }}">Tanya Pena</a>
                <a href="{{ route('cart') }}">Keranjang</a>
                <a href="{{ route('orders.history') }}">Cek pesanan</a>
            </nav>
            <small>© {{ now()->year }} Penahero</small>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
