<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Penahero')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/storefront.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('styles')
</head>

<body class="admin-surface font-sans">

    <header class="admin-header">
        <div class="admin-header-inner">
            <a class="brand-logo" href="{{ route('admin.dashboard') }}"><img src="{{ asset('images/logo.png') }}" alt="Penahero"></a>
            <nav class="admin-nav" aria-label="Navigasi admin">
                @foreach([
                    ['admin.dashboard', 'admin.dashboard', 'Dashboard'],
                    ['admin.products.index', 'admin.products.*', 'Produk'],
                    ['admin.orders', 'admin.orders*', 'Pesanan'],
                    ['admin.chat-history', 'admin.chat-history', 'Chat'],
                ] as [$route, $pattern, $label])
                    <a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            {{-- START Form keluar admin --}}
            <form action="{{ route('admin.logout') }}" method="post" class="admin-logout">
                @csrf
                <button type="submit">Keluar</button>
            </form>
            {{-- END Form keluar admin --}}
        </div>
    </header>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-6 mt-5">
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Content --}}
    <main class="max-w-7xl mx-auto px-3 sm:px-6 py-6 sm:py-8">
        @yield('content')
    </main>

    @stack('scripts')

</body>
</html>
