<article class="scent-card">
    <a href="{{ route('product.show', $product) }}">
        <div class="scent-card-photo">
            @if($photo = $product->publicImageUrl())
                <img src="{{ $photo }}" alt="{{ $product->name }}" loading="lazy">
            @else
                <span>Foto belum tersedia</span>
            @endif
        </div>
        <div class="scent-card-text">
            <div>
                <p class="kicker">{{ $product->category?->name }}</p>
                <h3>{{ $product->name }}</h3>
                <p class="muted">{{ $product->fragrance_family }}</p>
            </div>
            <span class="card-price">{{ $product->formattedPrice() }}</span>
        </div>
    </a>
    @if($quickAdd ?? false)
        {{-- START Tambah parfum dari katalog --}}
        <form class="scent-card-add" action="{{ route('cart.add', $product) }}" method="post">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button class="shop-button secondary" type="submit" aria-label="Tambahkan {{ $product->name }} ke keranjang">
                <span aria-hidden="true">+</span> Tambahkan
            </button>
        </form>
        {{-- END Tambah parfum dari katalog --}}
    @endif
</article>
