@extends('layouts.main')

@section('title', 'Riwayat pesanan')

@section('content')
    <section class="shop-shell content-section order-history" aria-labelledby="order-history-title">
        <header class="order-history-heading">
            <h1 id="order-history-title">Riwayat pesanan</h1>
            <p>Lihat status pembayaran, buka kembali nota, atau beri ulasan parfum yang kamu beli.</p>
        </header>

        <div class="order-history-layout">
            {{-- START Form cari pesanan --}}
            <form class="checkout-form order-lookup" method="post" action="{{ route('orders.lookup') }}">
                @csrf
                <h2>Cari pesanan</h2>
                <label>Nomor nota atau ID pesanan
                    <input name="reference" value="{{ old('reference') }}" maxlength="36" spellcheck="false" autocapitalize="none" required>
                    @error('reference') <span class="form-error" role="alert">{{ $message }}</span> @enderror
                </label>
                <label>Nomor telepon penerima
                    <input type="tel" name="phone" maxlength="24" autocomplete="tel" required>
                    @error('phone') <span class="form-error" role="alert">{{ $message }}</span> @enderror
                </label>
                <p class="muted">Salin ID dari nota dan gunakan nomor telepon yang dipakai saat memesan.</p>
                <button class="shop-button" type="submit">Buka pesanan</button>
            </form>
            {{-- END Form cari pesanan --}}

            <div class="order-history-list">
                <h2>Pesananmu</h2>
                @if($orders->isNotEmpty())
                    @include('components.orders.live', ['statusUrl' => route('orders.history-status'), 'liveLabel' => null])
                    <ul>
                        @foreach($orders as $order)
                            <li class="order-history-row">
                                <div>
                                    <time datetime="{{ $order->created_at->toAtomString() }}">{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y, H:i') }} WIB</time>
                                    <strong>{{ implode(', ', array_column($order->items, 'name')) ?: 'Pesanan Penahero' }}</strong>
                                    <small>{{ $order->reference }}</small>
                                </div>
                                <span class="receipt-status {{ $order->paid_at ? 'is-paid' : '' }}">
                                    {{ $order->paymentStatusLabel() }}{{ $order->midtrans_environment === 'sandbox' ? ' · Uji' : '' }}
                                </span>
                                <p>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                                <a class="text-link" href="{{ route('orders.receipt', $order->reference) }}">{{ $order->paid_at ? 'Buka nota' : 'Lihat pesanan' }} <span aria-hidden="true">→</span></a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="order-history-empty muted">Pesanan dari perangkat ini dan pesanan yang sudah kamu buka akan muncul di sini.</p>
                @endif
            </div>
        </div>
    </section>
@endsection
