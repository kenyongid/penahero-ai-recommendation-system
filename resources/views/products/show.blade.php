@extends('layouts.main')

@section('title', $product->name)

@section('content')
    <div class="shop-shell content-section">
        <nav class="breadcrumb" aria-label="Lokasi halaman">
            <a href="{{ route('catalog') }}">Koleksi</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $product->name }}</span>
        </nav>
        <article>
            <div class="product-hero">
                <figure class="product-portrait">
                    <div class="product-arch">
                        @if($photo = $product->publicImageUrl())
                            <img src="{{ $photo }}" alt="Parfum {{ $product->name }}" fetchpriority="high">
                        @else
                            <p>Foto belum tersedia</p>
                        @endif
                    </div>
                    <span class="portrait-mark" aria-hidden="true">✷</span>
                </figure>
                <div class="product-intro">
                    <p class="kicker">{{ $product->category?->name }}</p>
                    <h1>{{ $product->name }}</h1>
                    <p class="scent-family">{{ $product->fragrance_family }}</p>
                    @if($ratingSummary->total)
                        <a class="text-link product-rating-link" href="#ulasan-produk"><span aria-hidden="true">★</span> {{ number_format($ratingSummary->average, 1, ',', '.') }} dari 5 ({{ $ratingSummary->total }} ulasan)</a>
                    @endif
                    <p class="product-description">{{ $product->description }}</p>
                    <p class="product-price">{{ $product->formattedPrice() }}</p>
                    {{-- START Tambah parfum dari detail produk --}}
                    <form class="purchase-row" action="{{ route('cart.add', $product) }}" method="post">
                        @csrf
                        <label>Jumlah <input type="number" name="quantity" min="1" max="99" value="1" required></label>
                        <button type="submit" class="shop-button">Tambah ke keranjang</button>
                    </form>
                    {{-- END Tambah parfum dari detail produk --}}
                    @error('quantity') <p class="form-error" role="alert">{{ $message }}</p> @enderror
                    <a class="product-chat-link" href="{{ route('chatbot', ['product' => $product->slug]) }}">
                        <span class="chat-mark" aria-hidden="true">✧</span>
                        <span><strong>Tanya Pena</strong><small>Konsultasi tentang {{ $product->name }}</small></span>
                        <span class="chat-arrow" aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>

            @if($product->notes_top || $product->notes_mid || $product->notes_base)
                <section class="product-notes">
                    <h2 lang="en">Fragrance Notes</h2>
                    <dl class="notes-grid">
                        @foreach(['Top Notes' => $product->notes_top, 'Middle Notes' => $product->notes_mid, 'Base Notes' => $product->notes_base] as $label => $notes)
                            @if($notes)
                                <div><dt lang="en">{{ $label }}</dt><dd>{{ $notes }}</dd></div>
                            @endif
                        @endforeach
                    </dl>
                </section>
            @endif

            @if($product->philosophy || !empty($product->occasions))
                <section class="product-story">
                    @if($product->philosophy)
                        <div>
                            <h2>Filosofi</h2>
                            <p>{{ $product->philosophy }}</p>
                        </div>
                    @endif
                    @if(is_array($product->occasions) && $product->occasions)
                        <div>
                            <h2>Cocok untuk</h2>
                            <ul class="occasion-list">
                                @foreach($product->occasions as $occasion) <li>{{ $occasion }}</li> @endforeach
                            </ul>
                        </div>
                    @endif
                </section>
            @endif
        </article>

        <section class="product-reviews" id="ulasan-produk" aria-labelledby="product-reviews-title">
            <div class="section-title">
                <h2 id="product-reviews-title">Ulasan pembeli</h2>
                <a class="text-link" href="{{ route('orders.history') }}">Beri ulasan dari nota</a>
            </div>
            @if($reviews->isNotEmpty())
                <div class="home-review-grid">
                    @foreach($reviews as $review)
                        <figure class="home-review">
                            <div class="review-stars" role="img" aria-label="{{ $review->rating }} dari 5 bintang">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                            <blockquote>{{ $review->body }}</blockquote>
                            <figcaption><strong>{{ $review->display_name }}</strong><small>Pembelian terverifikasi</small></figcaption>
                        </figure>
                    @endforeach
                </div>
            @else
                <p class="muted">Belum ada ulasan untuk parfum ini.</p>
            @endif
        </section>

        <section class="related-section" aria-labelledby="related-title">
            <div class="section-title">
                <h2 id="related-title">Jelajahi aroma lain</h2>
                @include('shop.collection-link')
            </div>
            @if($relatedProducts->isNotEmpty())
                <div class="scent-grid">
                    @foreach($relatedProducts as $product)
                        @include('shop.product-card')
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
