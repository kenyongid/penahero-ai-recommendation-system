<nav class="bg-white border-b border-gray-100 sticky top-0 z-50">

```
<div class="max-w-7xl mx-auto px-6">

    <div class="flex items-center justify-between h-16">

        <a href="{{ route('admin.dashboard') }}"
           class="font-serif text-2xl font-bold tracking-[2px] uppercase text-[#064E3B]">

            PENA<span class="text-[#D4AF37]">HERO</span>

            <span class="ml-2 text-xs font-sans text-gray-400">
                Admin
            </span>

        </a>

        <div class="flex items-center gap-2">

            <a href="{{ route('admin.dashboard') }}"
               class="px-4 py-2 rounded-full text-sm
               {{ request()->routeIs('admin.dashboard')
                    ? 'bg-emerald-50 text-[#0F766E] font-medium'
                    : 'text-gray-500 hover:text-[#064E3B]' }}">

                Dashboard

            </a>

            <a href="{{ route('admin.products.index') }}"
               class="px-4 py-2 rounded-full text-sm
               {{ request()->routeIs('admin.products.*')
                    ? 'bg-emerald-50 text-[#0F766E] font-medium'
                    : 'text-gray-500 hover:text-[#064E3B]' }}">

                Produk

            </a>

            <a href="{{ route('admin.chat-history') }}"
               class="px-4 py-2 rounded-full text-sm
               {{ request()->routeIs('admin.chat-history')
                    ? 'bg-emerald-50 text-[#0F766E] font-medium'
                    : 'text-gray-500 hover:text-[#064E3B]' }}">

                Riwayat Chat

            </a>

            <form method="POST"
                  action="{{ route('admin.logout') }}">
                @csrf

                <button type="submit"
                        class="ml-2 px-4 py-2 text-sm rounded-full border border-gray-200 text-gray-500 hover:text-red-600 hover:border-red-200">

                    Keluar

                </button>

            </form>

        </div>

    </div>

</div>
```

</nav>
