@extends('layouts.admin')
@section('title', 'Dashboard — Penahero Admin')

@section('content')

@php($reportFilters = ['mode' => $mode, 'period' => $period, 'date' => $date->format('Y-m-d')])

<header class="report-heading">
    <h1>Dashboard toko</h1>
    <a class="report-button" href="{{ route('admin.orders', ['mode' => $mode]) }}">Lihat pesanan</a>
</header>

<div class="report-mode-bar">
    <nav class="report-tabs" aria-label="Sumber data laporan">
        <a href="{{ route('admin.dashboard', [...$reportFilters, 'mode' => 'store']) }}" @if($mode === 'store') aria-current="page" @endif>Penjualan toko</a>
        <a href="{{ route('admin.dashboard', [...$reportFilters, 'mode' => 'sandbox']) }}" @if($mode === 'sandbox') aria-current="page" @endif>Midtrans Sandbox</a>
    </nav>
    <p class="muted">
        @if($paymentMode)
            Koneksi Midtrans aktif di {{ $paymentMode === 'sandbox' ? 'Sandbox' : 'Production' }}.
        @else
            Midtrans belum dikonfigurasi.
        @endif
    </p>
</div>

@include('components.orders.live', [
    'statusUrl' => route('admin.orders.status'),
    'revision' => $paymentRevision,
    'liveLabel' => 'Data pesanan diperbarui otomatis.',
])

<div class="report-stats">
    @foreach([
        [$mode === 'sandbox' ? 'Pembayaran uji lunas' : 'Penjualan lunas', 'Rp '.number_format($report['revenue'], 0, ',', '.'), $report['label']],
        [$mode === 'sandbox' ? 'Pesanan uji lunas' : 'Pesanan lunas', number_format($report['count'], 0, ',', '.'), $report['label']],
        ['Menunggu pembayaran', $stats['pending_orders'], 'Semua periode'],
        ['Produk', $stats['total_products'], $stats['total_categories'].' koleksi'],
        ['Konsultasi', $stats['total_chats'], 'Sesi chatbot'],
    ] as [$label, $value, $scope])
        <article class="report-stat">
            <h2>{{ $label }}</h2>
            <strong>{{ $value }}</strong>
            <p>{{ $scope }}</p>
        </article>
    @endforeach
</div>

{{-- START Rekap penjualan --}}
<section class="sales-panel" aria-labelledby="sales-title" data-print-report>
    <div class="report-print-brand">
        <img src="{{ asset('images/logo.png') }}" alt="Penahero">
        <span>{{ $mode === 'sandbox' ? 'Midtrans Sandbox' : 'Penjualan toko' }}</span>
    </div>
    <header class="sales-panel-head">
        <div>
            <h2 id="sales-title">{{ $mode === 'sandbox' ? 'Rekap pembayaran uji' : 'Rekap penjualan' }}</h2>
            <p>{{ $report['label'] }} · WIB</p>
        </div>
        <div class="sales-panel-controls">
            <nav class="report-tabs" aria-label="Periode penjualan">
                @foreach(['week' => 'Mingguan', 'month' => 'Bulanan', 'year' => 'Tahunan'] as $key => $name)
                    <a href="{{ route('admin.dashboard', [...$reportFilters, 'period' => $key]) }}" @if($key === $period) aria-current="page" @endif>{{ $name }}</a>
                @endforeach
            </nav>
            <button type="button" class="report-button report-print-button" onclick="window.print()">Cetak PDF</button>
        </div>
    </header>

    <dl class="report-print-totals">
        <div><dt>Total subtotal produk</dt><dd>Rp {{ number_format($report['revenue'], 0, ',', '.') }}</dd></div>
        <div><dt>Pesanan lunas</dt><dd>{{ number_format($report['count'], 0, ',', '.') }}</dd></div>
    </dl>

    <div class="sales-legend"><span aria-hidden="true"></span> {{ $mode === 'sandbox' ? 'Subtotal produk dari pesanan uji lunas' : 'Subtotal produk dari pesanan lunas' }}</div>
    @if(!$report['count'])
        <p class="sales-empty">Belum ada pesanan lunas pada periode ini.</p>
    @endif
    <ul class="sales-chart" aria-label="Grafik penjualan per interval">
        @foreach($report['buckets'] as $bucket)
            <li>
                <span>{{ $bucket['label'] }}</span>
                <div class="sales-track" aria-hidden="true">
                    <span style="--sales-width: {{ 100 * $bucket['revenue'] / $report['peak'] }}%"></span>
                </div>
                <strong>Rp {{ number_format($bucket['revenue'], 0, ',', '.') }}</strong>
                <span class="sales-order-count">{{ $bucket['count'] }} pesanan</span>
            </li>
        @endforeach
    </ul>

    <div class="sales-products">
        <h3 id="sales-products-title">Penjualan per parfum</h3>
        <table aria-labelledby="sales-products-title">
            <thead>
                <tr>
                    <th scope="col">Parfum</th>
                    <th scope="col">Unit</th>
                    <th scope="col">Pesanan</th>
                    <th scope="col">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['products'] as $productSales)
                    <tr>
                        <th scope="row">{{ $productSales['name'] }}</th>
                        <td>{{ number_format($productSales['units'], 0, ',', '.') }}</td>
                        <td>{{ number_format($productSales['orders'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($productSales['revenue'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada rincian parfum pada periode ini.</td></tr>
                @endforelse
            </tbody>
            @if($report['products'])
                <tfoot>
                    <tr>
                        <th scope="row">Total rincian</th>
                        <td>{{ number_format(array_sum(array_column($report['products'], 'units')), 0, ',', '.') }}</td>
                        <td></td>
                        <td>Rp {{ number_format(array_sum(array_column($report['products'], 'revenue')), 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>

    <nav class="report-navigation" aria-label="Perpindahan periode laporan">
        <a href="{{ route('admin.dashboard', [...$reportFilters, 'date' => $report['previous']]) }}">← Periode sebelumnya</a>
        @if($report['next'] <= $today->format('Y-m-d'))
            <a href="{{ route('admin.dashboard', [...$reportFilters, 'date' => $report['next']]) }}">Periode berikutnya →</a>
        @endif
    </nav>
</section>
{{-- END Rekap penjualan --}}

{{-- Recent Products --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
  <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
    <h2 class="font-serif text-xl font-semibold text-[#064E3B]">Produk Terbaru</h2>
  </div>
  {{-- Search --}}
<div class="bg-white rounded-2xl border border-gray-100 p-5">

    {{-- START Form cari produk terbaru --}}
    <form method="GET" class="flex flex-col md:flex-row gap-3">
        <input type="hidden" name="mode" value="{{ $mode }}">
        <input type="hidden" name="period" value="{{ $period }}">
        <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama parfum..."
            class="flex-1 px-4 py-3 rounded-xl border border-gray-200 focus:border-[#0F766E] focus:ring-0">

        <button
            type="submit"
            class="px-5 py-3 bg-[#0F766E] text-white rounded-xl hover:bg-[#064E3B] transition">
            Cari
        </button>

    </form>
    {{-- END Form cari produk terbaru --}}

</div>

  <div class="overflow-x-auto">
    <table class="w-full">
      <thead>
        <tr class="bg-gray-50 text-left">
          <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-400">Produk</th>
          <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-400">Koleksi</th>
          <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-400">Fragrance Family</th>
          <th class="px-6 py-3 text-xs font-medium uppercase tracking-wider text-gray-400">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-50">
        @forelse($products as $product)
        <tr class="hover:bg-gray-50/50 transition-colors">

          {{-- Kolom Produk: gambar + nama + harga --}}
          <td class="px-6 py-4">
            <div class="flex items-center gap-3">
              <div class="w-10 h-[52px] rounded-lg overflow-hidden flex-shrink-0 bg-gray-100">
                @if($imageUrl = $product->publicImageUrl())
                  <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                  <span class="flex h-full items-center justify-center text-center text-[10px] text-gray-500">Tanpa foto</span>
                @endif
              </div>

              <div>
                <div class="font-serif text-base font-semibold text-[#064E3B]">
                  {{ $product->name }}
                </div>
                <div class="text-xs text-gray-400">
                  {{ $product->formattedPrice() }}
                </div>
              </div>
            </div>
          </td>

          <td class="px-6 py-4 text-sm text-gray-600">
            {{ $product->category->name }}
          </td>

          <td class="px-6 py-4">
            <span class="text-xs px-2.5 py-1 rounded-full bg-emerald-50 text-[#0F766E]">
              {{ $product->fragrance_family }}
            </span>
          </td>

          <td class="px-6 py-4">
            <span class="text-xs px-2.5 py-1 rounded-full
              {{ $product->status === 'active'
                  ? 'bg-green-100 text-green-700'
                  : 'bg-gray-100 text-gray-500' }}">
              {{ $product->status === 'active' ? 'Aktif' : 'Draft' }}
            </span>
          </td>

        </tr>
        @empty
        <tr><td colspan="4" class="px-6 py-4">Tidak ada produk yang cocok.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
