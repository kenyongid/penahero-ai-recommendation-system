@extends('layouts.main')

@section('title', 'Koleksi parfum')

@section('content')
    <section class="shop-shell content-section">
        <div class="page-heading">
            <p class="kicker">Katalog Penahero</p>
            <h1>Temukan aromamu.</h1>
            <p class="muted">Jelajahi koleksi berdasarkan karakter aroma atau seri favoritmu.</p>
        </div>
        {{-- START Form filter katalog --}}
        <form class="catalog-toolbar" action="{{ route('catalog') }}" method="get">
            <label>Cari parfum
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Nama atau karakter aroma">
            </label>
            <label>Koleksi
                <select name="category">
                    <option value="">Semua koleksi</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Karakter aroma
                <select name="filter">
                    @foreach(['Semua', 'Fresh', 'Sweet', 'Woody', 'Oriental', 'Floral'] as $family)
                        <option @selected($activeFilter === $family)>{{ $family }}</option>
                    @endforeach
                </select>
            </label>
            <button class="shop-button" type="submit">Cari parfum</button>
            @if(request()->filled('search') || request()->filled('category') || $activeFilter !== 'Semua')
                <a class="text-link" href="{{ route('catalog') }}">Reset</a>
            @endif
        </form>
        {{-- END Form filter katalog --}}
        <p class="muted results-count">{{ $products->total() }} parfum</p>
        <div class="scent-grid catalog-grid">
            @forelse($products as $product)
                @include('shop.product-card')
            @empty
                <div class="catalog-empty">
                    <p>Belum ada parfum yang cocok. Coba kata kunci lain atau lihat semua parfum.</p>
                    <a class="shop-button secondary" href="{{ route('catalog') }}">Lihat semua parfum</a>
                </div>
            @endforelse
        </div>
        @if($products->hasPages())
            <nav class="shop-pagination" aria-label="Halaman katalog">
                @if($products->previousPageUrl()) <a class="shop-button secondary" href="{{ $products->previousPageUrl() }}">Sebelumnya</a> @endif
                <span>Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}</span>
                @if($products->nextPageUrl()) <a class="shop-button secondary" href="{{ $products->nextPageUrl() }}">Berikutnya</a> @endif
            </nav>
        @endif
    </section>
@endsection
