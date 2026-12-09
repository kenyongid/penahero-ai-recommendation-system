@extends('layouts.main')

@section('title', $order->paid_at ? 'Nota pembelian' : 'Ringkasan pesanan')

@section('content')
    <section class="notebook shop-shell content-section">
        <a class="receipt-back text-link" href="{{ route('orders.history') }}">← Riwayat pesanan</a>

        <div class="receipt-layout {{ $reviewProducts->isNotEmpty() ? 'has-reviews' : '' }}">
            <div class="receipt-main">
                {{-- START Nota pesanan --}}
                <article class="receipt" aria-labelledby="receipt-title">
                    <header class="receipt-header">
                        <a class="brand-logo" href="{{ route('home') }}"><img src="{{ asset('images/logo.png') }}" alt="Penahero"></a>
                        <span class="receipt-status {{ $order->paid_at ? 'is-paid' : '' }}">
                            {{ $order->paymentStatusLabel() }}{{ $order->midtrans_environment === 'sandbox' ? ' · Uji' : '' }}
                        </span>
                        <div class="receipt-title">
                            <h1 id="receipt-title">{{ $order->paid_at ? 'Nota pembelian' : 'Ringkasan pesanan' }}</h1>
                            <p>Nomor nota / ID pesanan <span>{{ $order->reference }}</span></p>
                        </div>
                    </header>

                    <dl class="receipt-details">
                        <div>
                            <dt>Tanggal pesanan</dt>
                            <dd>{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y, H:i') }} WIB</dd>
                            @if($order->paid_at)
                                <dt>Dibayar pada</dt>
                                <dd>{{ $order->paid_at->timezone('Asia/Jakarta')->format('d/m/Y, H:i') }} WIB</dd>
                            @endif
                        </div>
                        @if($order->hasRecipient())
                            <div>
                                <dt>Penerima</dt>
                                <dd>
                                    <strong>{{ $order->name }}</strong>
                                    <span>{{ $order->phone }}</span>
                                    <span>{{ $order->address }}</span>
                                </dd>
                            </div>
                        @endif
                    </dl>

                    <div class="receipt-items">
                        <h2>Rincian parfum</h2>
                        <ul>
                            @foreach($order->items as $item)
                                <li>
                                    <div>
                                        <strong>{{ $item['name'] }}</strong>
                                        <p>{{ $item['quantity'] }} × Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                    </div>
                                    <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="receipt-total">
                            <span>{{ $order->paid_at ? 'Total dibayar' : 'Subtotal produk' }}</span>
                            <strong>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                        </div>
                        <p class="receipt-shipping muted">Ongkir dikonfirmasi terpisah oleh toko.</p>
                    </div>
                </article>
                {{-- END Nota pesanan --}}

                @if(session('payment_notice') && !$order->paid_at)
                    <p class="shop-notice receipt-notice" role="status">{{ session('payment_notice') }}</p>
                @endif
                @if($order->paymentWindowExpired())
                    <p class="shop-notice receipt-notice">Batas pembayaran telah berakhir. Jika sudah membayar, periksa status sebelum membuat pesanan baru.</p>
                @elseif($order->canPayOnline())
                    <p class="shop-notice receipt-notice">Bayar sebelum {{ $order->created_at->copy()->addMinutes(\App\Models\Order::PAYMENT_WINDOW_MINUTES)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB.</p>
                @endif

                @include('components.orders.live', [
                    'statusUrl' => route('orders.status', $order->reference),
                    'revision' => $order->receiptRevision(),
                    'liveLabel' => $order->paymentPending() && $midtransReady ? 'Status pembayaran diperiksa otomatis.' : null,
                ])

                <div class="receipt-actions">
                    @if($midtransReady && $order->canPayOnline())
                        {{-- START Lanjutkan pembayaran --}}
                        <form action="{{ route('checkout.pay') }}" method="post">
                            @csrf
                            <input type="hidden" name="reference" value="{{ $order->reference }}">
                            <button class="shop-button" type="submit">Lanjutkan pembayaran</button>
                        </form>
                        {{-- END Lanjutkan pembayaran --}}
                    @endif
                    @if($midtransReady && $order->paymentPending())
                        {{-- START Periksa status pembayaran --}}
                        <form action="{{ route('checkout.payment-status') }}" method="post">
                            @csrf
                            <input type="hidden" name="reference" value="{{ $order->reference }}">
                            <button class="shop-button secondary" type="submit">Periksa status pembayaran</button>
                        </form>
                        {{-- END Periksa status pembayaran --}}
                    @endif
                    @if($order->paid_at)
                        <button class="shop-button secondary" type="button" onclick="window.print()">Cetak nota</button>
                        @if($reviewProducts->contains(fn ($product) => !$reviews->has($product->id)))
                            <a class="shop-button" href="#ulasan">Beri ulasan</a>
                        @endif
                    @elseif($order->midtrans_environment && !$midtransReady)
                        <p class="muted">Pembayaran Midtrans belum tersedia untuk pesanan ini.</p>
                    @endif
                    <a class="text-link" href="{{ route('catalog') }}">Kembali ke koleksi</a>
                </div>
            </div>

            {{-- START Ulasan pascapembelian --}}
            @if($reviewProducts->isNotEmpty())
                <section class="order-reviews" id="ulasan" aria-labelledby="order-reviews-title">
                    <header class="order-reviews-heading">
                        <h2 id="order-reviews-title">Ulasan parfum</h2>
                        <p>{{ $order->midtrans_environment === 'sandbox' ? 'Ulasan Sandbox tersimpan sebagai data uji.' : 'Bagikan pengalamanmu memakai parfum ini.' }}</p>
                    </header>

                    @if(session('review_success'))
                        <p class="review-feedback" data-review-success role="status">
                            <span data-review-title>Syukran sudah memberikan ulasan!</span>
                            <span data-review-message>Jazakumullahu khairan.</span>
                        </p>
                    @endif

                    @foreach($reviewProducts as $product)
                        @php
                            $review = $reviews->get($product->id);
                            $formErrors = $errors->getBag('review'.$product->id);
                            $rating = $formErrors->any() ? old('rating') : $review?->rating;
                        @endphp
                        <article class="review-entry">
                            <header class="review-product">
                                @if($photo = $product->publicImageUrl())
                                    <img src="{{ $photo }}" alt="" width="58" height="67" loading="lazy">
                                @endif
                                <div>
                                    <h3>{{ $product->name }}</h3>
                                    @if($product->fragrance_family)
                                        <p>{{ $product->fragrance_family }}</p>
                                    @endif
                                </div>
                            </header>

                            @if($review)
                                <div class="saved-review">
                                    <span class="review-stars" role="img" aria-label="{{ $review->rating }} dari 5 bintang">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                                    <p>{{ $review->body }}</p>
                                </div>
                                <details class="review-edit" @if($formErrors->any()) open @endif>
                                    <summary class="text-link">Edit ulasan</summary>
                            @endif

                            {{-- START Form ulasan --}}
                            <form class="checkout-form review-form" action="{{ route('checkout.review', $product) }}" method="post" aria-label="Ulasan {{ $product->name }}">
                                @csrf
                                <input type="hidden" name="reference" value="{{ $order->reference }}">
                                @foreach($formErrors->all() as $message)
                                    <p class="form-error" role="alert">{{ $message }}</p>
                                @endforeach
                                <fieldset>
                                    <legend>Penilaian</legend>
                                    <div class="rating-input">
                                        @for($star = 1; $star <= 5; $star++)
                                            <input class="sr-only" type="radio" name="rating" id="rating-{{ $product->id }}-{{ $star }}" value="{{ $star }}" @checked($rating == $star) required>
                                            <label for="rating-{{ $product->id }}-{{ $star }}"><span aria-hidden="true">★</span><span class="sr-only">{{ $star }} dari 5 bintang</span></label>
                                        @endfor
                                    </div>
                                </fieldset>
                                <label>Nama penulis
                                    <input name="display_name" maxlength="60" autocomplete="nickname" value="{{ $formErrors->any() ? old('display_name') : $review?->display_name }}" required>
                                </label>
                                <label>Ulasanmu
                                    <textarea name="body" rows="3" maxlength="500" required>{{ $formErrors->any() ? old('body') : $review?->body }}</textarea>
                                </label>
                                <button class="shop-button" type="submit">{{ $review ? 'Perbarui ulasan' : 'Kirim ulasan' }}</button>
                            </form>
                            {{-- END Form ulasan --}}

                            @if($review)
                                </details>
                            @endif
                        </article>
                    @endforeach
                </section>
            @endif
            {{-- END Ulasan pascapembelian --}}
        </div>
    </section>
@endsection

@if(session('review_success') && (\Illuminate\Support\Facades\Vite::isRunningHot() || is_file(public_path('build/manifest.json'))))
    @push('scripts')
        @vite('resources/js/app.js')
    @endpush
@endif
