{{-- START Filter dan daftar ulasan --}}
{{-- START Form filter ulasan --}}
<form class="catalog-toolbar review-filters" action="{{ $filterUrl }}" method="get" aria-label="Filter ulasan">
    <label>Parfum
        <select name="parfum">
            <option value="">Semua parfum</option>
            @foreach($reviewProducts as $product)
                <option value="{{ $product->slug }}" @selected(($reviewFilters['parfum'] ?? null) === $product->slug)>{{ $product->name }}</option>
            @endforeach
        </select>
    </label>
    <label>Bintang
        <select name="bintang">
            <option value="">Semua rating</option>
            @for($star = 5; $star >= 1; $star--)
                <option value="{{ $star }}" @selected(($reviewFilters['bintang'] ?? null) === $star)>{{ $star }} bintang</option>
            @endfor
        </select>
    </label>
    <button class="shop-button" type="submit">Terapkan</button>
    @if($reviewFilters)
        <a class="text-link" href="{{ $filterUrl }}">Reset</a>
    @endif
</form>
{{-- END Form filter ulasan --}}

@if($reviews->isNotEmpty())
    <div class="home-review-grid">
        @foreach($reviews as $review)
            <figure class="home-review">
                <div class="review-stars" role="img" aria-label="{{ $review->rating }} dari 5 bintang">
                    <span aria-hidden="true">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                </div>
                <blockquote>{{ $review->body }}</blockquote>
                <figcaption>
                    <strong>{{ $review->display_name }}</strong>
                    <a class="text-link" href="{{ route('product.show', $review->product) }}">{{ $review->product->name }}</a>
                    @if($review->order?->midtrans_environment === 'sandbox')
                        <small class="review-test-label">Ulasan uji Sandbox</small>
                    @endif
                </figcaption>
            </figure>
        @endforeach
    </div>
@else
    <div class="reviews-empty">
        @if($reviewFilters)
            <p>Belum ada ulasan yang cocok dengan filter ini.</p>
        @else
            <span class="review-stars" aria-hidden="true">☆☆☆☆☆</span>
            <p>Belum ada ulasan. Ulasan dapat ditulis dari halaman pesanan setelah pembayaran dikonfirmasi.</p>
            @if(session('last_order'))
                <a class="text-link" href="{{ route('checkout.confirmation') }}#ulasan">Lihat pesananmu</a>
            @endif
        @endif
    </div>
@endif
{{-- END Filter dan daftar ulasan --}}
