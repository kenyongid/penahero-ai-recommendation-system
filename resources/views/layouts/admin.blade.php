<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Penahero')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emeraldPrimary: '#0F766E',
                        emeraldDark: '#064E3B',
                        goldAccent: '#D4AF37'
                    },
                    fontFamily: {
                        serif: ['Cormorant Garamond', 'serif'],
                        sans: ['DM Sans', 'sans-serif']
                    }
                }
            }
        }
    </script>

    @stack('styles')
</head>

<body class="bg-gray-50 font-sans">

    {{-- Navbar Admin --}}
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">

            <a href="{{ route('admin.dashboard') }}"
               class="font-serif text-2xl font-bold text-emeraldDark">
                PENA<span class="text-goldAccent">HERO</span>

                <span class="text-xs font-sans text-gray-400 ml-1">
                    Admin
                </span>
            </a>

            <div class="flex items-center gap-2">

                <a href="{{ route('admin.dashboard') }}"
                   class="px-4 py-2 rounded-full text-sm
                   {{ request()->routeIs('admin.dashboard')
                        ? 'bg-emerald-50 text-emeraldPrimary font-medium'
                        : 'text-gray-500 hover:text-emeraldDark' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="px-4 py-2 rounded-full text-sm
                   {{ request()->routeIs('admin.products.*')
                        ? 'bg-emerald-50 text-emeraldPrimary font-medium'
                        : 'text-gray-500 hover:text-emeraldDark' }}">
                    Produk
                </a>

                <a href="{{ route('admin.chat-history') }}"
                   class="px-4 py-2 rounded-full text-sm
                   {{ request()->routeIs('admin.chat-history')
                        ? 'bg-emerald-50 text-emeraldPrimary font-medium'
                        : 'text-gray-500 hover:text-emeraldDark' }}">
                    Riwayat Chat
                </a>

                <form action="{{ route('admin.logout') }}"
                      method="POST">
                    @csrf

                    <button type="submit"
                            class="ml-2 px-4 py-2 text-sm border rounded-full border-gray-200 text-gray-500 hover:text-red-600 hover:border-red-200">
                        Keluar
                    </button>
                </form>

            </div>

        </div>

    </nav>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-6 mt-5">
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Content --}}
    <main class="max-w-7xl mx-auto px-6 py-8">
        @yield('content')
    </main>

    @stack('scripts')

</body>
</html>