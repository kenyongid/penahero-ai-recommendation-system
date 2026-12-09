@extends('layouts.main')

@section('title', 'Parfum untuk setiap momen')

@section('content')
    {{-- START Slideshow beranda --}}
    <section class="shop-hero">
        <div class="shop-shell hero-grid">
            <div class="hero-copy">
                <p class="kicker">Koleksi parfum Penahero</p>
                <h1 lang="en">is not a parfume,<br><em>is you</em></h1>
                <p>Temukan aroma yang menemani ritme harimu, dari hening menjelang Subuh hingga pertemuan selepas senja.</p>
                <div class="button-row">
                    @include('shop.collection-link', ['collectionLabel' => 'Jelajahi koleksi'])
                    <a class="shop-button ghost" href="{{ route('chatbot') }}">Konsultasi dengan Pena</a>
                </div>
            </div>
            @if($slides->isNotEmpty())
                <section class="hero-carousel" aria-label="Slideshow parfum Best Seller" data-hero-carousel>
                    <div class="hero-portrait">
                        <span class="arch-star" aria-hidden="true">✷</span>
                        @foreach($slides as $slide)
                            <a class="hero-slide" href="{{ route('product.show', $slide['product']) }}" @unless($loop->first) hidden @endunless>
                                <div class="portrait-arch">
                                    <img src="{{ $slide['photo'] }}" alt="{{ $slide['product']->name }}"
                                        @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                                </div>
                                <span class="hero-caption">{{ $slide['product']->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </section>

    {{-- END Slideshow beranda --}}

    @if($bestSellers->isNotEmpty())
        <section class="home-bestsellers" aria-labelledby="bestsellers-title">
            <div class="shop-shell">
                <header class="section-title">
                    <h2 id="bestsellers-title" lang="en">Best Sellers</h2>
                    @include('shop.collection-link', ['collectionLabel' => 'Lihat semua parfum'])
                </header>
                <div class="scent-grid home-bestseller-grid">
                    @foreach($bestSellers as $product)
                        @include('shop.product-card', ['product' => $product, 'quickAdd' => true])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- START Kata pelanggan --}}
    <section class="home-reviews" aria-labelledby="reviews-title">
        <div class="shop-shell">
            <h2 id="reviews-title">Kata pelanggan</h2>
            @include('reviews.list', ['filterUrl' => route('home').'#reviews-title'])
            @if($moreReviews)
                <div class="reviews-more">
                    <a class="shop-button secondary" href="{{ route('reviews.index', $reviewFilters) }}">Lihat selengkapnya</a>
                </div>
            @endif
        </div>
    </section>

    {{-- END Kata pelanggan --}}

    @foreach($collections as $name => $products)
        @if($products->isNotEmpty())
            <section class="shop-shell collection-section">
                <div class="section-title">
                    <h2>{{ $name }}</h2>
                    @include('shop.collection-link', [
                        'collectionLabel' => 'Lihat koleksi',
                        'collectionUrl' => route('catalog', ['category' => $products->first()->category_id]),
                    ])
                </div>
                <div class="scent-grid">
                    @foreach($products as $product)
                        @include('shop.product-card')
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach
@endsection

@push('scripts')
    <script src="{{ asset('js/home-carousel.js') }}" defer></script>
@endpush
