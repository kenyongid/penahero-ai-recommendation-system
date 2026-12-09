@extends('layouts.main')

@section('title', 'Keranjang')

@section('content')
    <section class="shop-shell content-section cart-page">
        <header class="page-heading cart-heading">
            <div>
                <h1>Keranjang</h1>
                <p class="muted">{{ $items->sum('quantity') }} botol</p>
            </div>
            <a class="text-link" href="{{ route('catalog') }}">Kembali ke koleksi <span aria-hidden="true">↗</span></a>
        </header>
        @if(session('status')) <p class="shop-notice" role="status">{{ session('status') }}</p> @endif
        @error('quantity') <p class="form-error" role="alert">{{ $message }}</p> @enderror
        @if($items->isEmpty())
            <div class="empty-bag">
                <span aria-hidden="true">✧</span>
                <h2>Keranjang masih kosong.</h2>
                <a class="shop-button" href="{{ route('catalog') }}">Jelajahi koleksi</a>
                @if(session('last_order'))
                    <a class="text-link" href="{{ route('checkout.confirmation') }}">Lihat nota terakhir</a>
                @endif
            </div>
        @else
            <div class="order-grid cart-grid">
                <section class="cart-lines" aria-labelledby="cart-items-title">
                    <div class="cart-line-header"><h2 id="cart-items-title">Parfum pilihanmu</h2><span>Subtotal</span></div>
                    @foreach($items as $item)
                        @php($product = $item['product'])
                        <article class="cart-item">
                            <a class="cart-photo" href="{{ route('product.show', $product) }}">
                                @if($photo = $product->publicImageUrl())
                                    <img src="{{ $photo }}" alt="{{ $product->name }}">
                                @else
                                    <span>{{ $product->name }}</span>
                                @endif
                            </a>
                            <div class="cart-item-main">
                                <h2><a href="{{ route('product.show', $product) }}">{{ $product->name }}</a></h2>
                                <p class="muted">{{ $product->fragrance_family }}</p>
                                <p class="cart-unit-price">{{ $product->formattedPrice() }} per botol</p>
                                <div class="cart-actions">
                                    {{-- START Ubah jumlah parfum --}}
                                    <form action="{{ route('cart.update', $product) }}" method="post">
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only" for="qty-{{ $product->id }}">Jumlah {{ $product->name }}</label>
                                        <input id="qty-{{ $product->id }}" type="number" name="quantity" min="1" max="99" required value="{{ $item['quantity'] }}">
                                        <button class="text-link" type="submit">Perbarui</button>
                                    </form>
                                    {{-- END Ubah jumlah parfum --}}
                                    {{-- START Hapus parfum dari keranjang --}}
                                    <form action="{{ route('cart.remove', $product) }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-link" type="submit" aria-label="Hapus {{ $product->name }}">Hapus</button>
                                    </form>
                                    {{-- END Hapus parfum dari keranjang --}}
                                </div>
                            </div>
                            <strong>Rp {{ number_format($item['total'], 0, ',', '.') }}</strong>
                        </article>
                    @endforeach
                </section>
                <aside class="order-summary cart-summary">
                    <h2>Ringkasan pesanan</h2>
                    <div class="summary-row"><span>Subtotal produk</span><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                    @if($paymentMode === 'sandbox')
                        <p class="cart-payment-note">Mode uji Midtrans Sandbox. Jangan gunakan data pribadi atau kartu asli.</p>
                    @endif
                    @if($paymentMode)
                        <p class="muted">Isi data penerima di bawah, lalu bayar di Midtrans dalam 1 jam sejak pesanan dibuat. Ongkir dikonfirmasi terpisah oleh toko.</p>
                        <p class="muted">Jika berhenti sebelum membayar, buka kembali pesanan dari menu <a href="{{ route('orders.history') }}">Pesanan</a>.</p>
                    @else
                        <p class="cart-payment-note">Pembayaran sedang tidak tersedia. Pilihanmu tetap tersimpan di keranjang.</p>
                    @endif
                    {{-- START Checkout Midtrans --}}
                    @if($paymentMode)
                    <form class="cart-recipient-form" action="{{ route('checkout.place') }}" method="post">
                        @csrf
                        <input type="hidden" name="reference" value="{{ $reference }}">
                        <label>Nama penerima
                            <input name="name" autocomplete="shipping name" maxlength="100" value="{{ old('name') }}" required>
                            @error('name') <span role="alert">{{ $message }}</span> @enderror
                        </label>
                        <label>Nomor telepon
                            <input name="phone" type="tel" autocomplete="shipping tel" maxlength="24" value="{{ old('phone') }}" required>
                            @error('phone') <span role="alert">{{ $message }}</span> @enderror
                        </label>
                        <label>Alamat pengiriman
                            <textarea name="address" autocomplete="shipping street-address" maxlength="1000" rows="3" required>{{ old('address') }}</textarea>
                            @error('address') <span role="alert">{{ $message }}</span> @enderror
                        </label>
                        <button class="shop-button light" type="submit">Lanjut ke Midtrans <span aria-hidden="true">→</span></button>
                    </form>
                    @endif
                    {{-- END Checkout Midtrans --}}
                </aside>
            </div>
        @endif
        @if($recommendations->isNotEmpty())
            <section class="cart-recommendations" aria-labelledby="cart-recommendations-title">
                <header class="section-title">
                    <h2 id="cart-recommendations-title">{{ $items->isEmpty() ? 'Temukan aroma pilihanmu' : 'Lengkapi koleksimu' }}</h2>
                    <a class="text-link" href="{{ route('catalog') }}">Lihat semua</a>
                </header>
                <div class="cart-recommendation-grid" data-cart-carousel role="region" tabindex="0" aria-label="Geser untuk melihat rekomendasi parfum">
                    @foreach($recommendations as $product)
                        @include('shop.product-card', ['product' => $product, 'quickAdd' => true])
                    @endforeach
                </div>
            </section>
        @endif
    </section>
@endsection

@push('scripts')
    @if($recommendations->count() > 1)
        <script src="{{ asset('js/cart-carousel.js') }}" defer></script>
    @endif
@endpush
