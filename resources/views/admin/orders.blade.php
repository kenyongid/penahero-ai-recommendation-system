@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
    <div class="max-w-6xl mx-auto">
        <header class="report-heading">
            <h1>{{ $mode === 'sandbox' ? 'Pesanan Sandbox' : 'Pesanan toko' }}</h1>
            <a class="report-button" href="{{ route('admin.dashboard', ['mode' => $mode]) }}">Lihat rekap</a>
        </header>
        <div class="report-mode-bar">
            <nav class="report-tabs" aria-label="Filter pesanan">
                @foreach([null, 'store', 'sandbox'] as $filter)
                    <a href="{{ route('admin.orders', ['mode' => $filter, 'status' => $expired ? 'expired' : null]) }}" @if($mode === $filter) aria-current="page" @endif>
                        {{ match($filter) { 'store' => 'Pesanan toko', 'sandbox' => 'Midtrans Sandbox', default => 'Semua' } }}
                    </a>
                @endforeach
            </nav>
            <a class="report-button" href="{{ route('admin.orders', ['mode' => $mode, 'status' => $expired ? null : 'expired']) }}">
                {{ $expired ? 'Kembali ke daftar pesanan' : 'Arsip kedaluwarsa' }}
            </a>
        </div>
        @include('components.orders.live', [
            'statusUrl' => route('admin.orders.status'),
            'revision' => $paymentRevision,
            'liveLabel' => 'Status pembayaran diperbarui otomatis.',
        ])

        {{-- START Form cari pesanan admin --}}
        <form class="admin-order-search" action="{{ route('admin.orders') }}" method="get">
            @if($mode) <input type="hidden" name="mode" value="{{ $mode }}"> @endif
            @if($expired) <input type="hidden" name="status" value="expired"> @endif
            <label for="order-reference">Cari nomor nota atau ID pesanan</label>
            <input id="order-reference" name="reference" value="{{ old('reference', $reference) }}" maxlength="36" spellcheck="false" autocapitalize="none">
            <button class="report-button" type="submit">Cari</button>
            @if($reference) <a class="text-link" href="{{ route('admin.orders', ['mode' => $mode]) }}">Hapus pencarian</a> @endif
            @error('reference') <p class="form-error" role="alert">{{ $message }}</p> @enderror
        </form>
        {{-- END Form cari pesanan admin --}}

        <div class="admin-order-list">
            @forelse($orders as $order)
                <article class="admin-order">
                    <div class="admin-order-header">
                        <div>
                            <h2>{{ $order->name ?: 'Menunggu data penerima' }}</h2>
                            <p class="muted">{{ $order->reference }}</p>
                        </div>
                        <span class="receipt-status {{ $order->paid_at ? 'is-paid' : '' }}">{{ $order->paymentStatusLabel() }}</span>
                    </div>
                    <div class="admin-order-info">
                        <div>
                            <p class="muted">Penerima</p>
                            <p>{{ $order->phone ?: 'Nomor telepon belum tersedia' }}</p>
                            @if($order->address)<p class="whitespace-pre-line">{{ $order->address }}</p>@endif
                        </div>
                        <div>
                            <p class="muted">{{ $order->paid_at ? 'Pembayaran diterima' : 'Pesanan dibuat' }}</p>
                            <strong>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                            <p>{{ ($order->paid_at ?? $order->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
                            @if($order->midtrans_environment)
                                <p class="muted">{{ $order->midtrans_environment === 'sandbox' ? 'Midtrans Sandbox · Uji' : 'Midtrans' }}</p>
                            @endif
                        </div>
                    </div>
                    <ul class="admin-order-items">
                        @foreach($order->items as $item)
                            <li>{{ $item['name'] }} × {{ $item['quantity'] }}</li>
                        @endforeach
                    </ul>
                    @if($order->paid_at && $order->midtrans_environment && !$order->hasRecipient())
                        @php($recipientErrors = $errors->getBag('recipient'.$order->id))
                        <details class="admin-recipient" @if($recipientErrors->any()) open @endif>
                            <summary class="text-link">Catat data penerima</summary>
                            {{-- START Form data penerima --}}
                            <form class="checkout-form" method="post" action="{{ route('admin.orders.recipient', $order) }}">
                                @csrf
                                @method('PATCH')
                                <p class="muted">Gunakan data dari notifikasi pesanan Midtrans.</p>
                                @if(blank($order->name))
                                    <label>Nama penerima <input name="name" maxlength="100" value="{{ $recipientErrors->any() ? old('name') : '' }}" required></label>
                                @endif
                                @if(blank($order->phone))
                                    <label>Nomor telepon <input name="phone" type="tel" maxlength="24" value="{{ $recipientErrors->any() ? old('phone') : '' }}" required></label>
                                @endif
                                @if(blank($order->address))
                                    <label>Alamat pengiriman <textarea name="address" maxlength="1000" rows="2" required>{{ $recipientErrors->any() ? old('address') : '' }}</textarea></label>
                                @endif
                                @foreach($recipientErrors->all() as $message)
                                    <p class="form-error" role="alert">{{ $message }}</p>
                                @endforeach
                                <button class="report-button" type="submit">Simpan data penerima</button>
                            </form>
                            {{-- END Form data penerima --}}
                        </details>
                    @endif
                    @unless($order->midtrans_environment)
                        {{-- START Form status pembayaran manual --}}
                        <form action="{{ route('admin.orders.payment', $order) }}" method="post">
                            @csrf
                            @method('PATCH')
                            <button class="report-button" name="payment" value="{{ $order->paid_at ? 'pending' : 'paid' }}">
                                {{ $order->paid_at ? 'Batalkan tanda lunas' : 'Tandai lunas' }}
                            </button>
                        </form>
                        {{-- END Form status pembayaran manual --}}
                    @endunless
                </article>
            @empty
                <p class="muted">{{ $reference ? 'ID tersebut tidak ditemukan.' : 'Belum ada pesanan.' }}</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
@endsection
