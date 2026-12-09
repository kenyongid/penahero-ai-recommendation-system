@extends('layouts.admin')
@section('title', 'Dashboard — Penahero Admin')

@section('content')

@php
    $reportFilters = ['mode' => $mode, 'period' => $period, 'date' => $date->format('Y-m-d')];
@endphp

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
        ['Parfum terjual', number_format($report['units'], 0, ',', '.'), 'Unit · '.$report['label']],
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
                @foreach(['day' => 'Harian', 'week' => 'Mingguan', 'month' => 'Bulanan', 'year' => 'Tahunan'] as $key => $name)
                    <a href="{{ route('admin.dashboard', [...$reportFilters, 'period' => $key]) }}" @if($key === $period) aria-current="page" @endif>{{ $name }}</a>
                @endforeach
            </nav>
            <form class="report-date" method="GET" action="{{ route('admin.dashboard') }}">
                <input type="hidden" name="mode" value="{{ $mode }}">
                <input type="hidden" name="period" value="{{ $period }}">
                <label for="report-date">Tanggal</label>
                <input id="report-date" name="date" type="date" value="{{ $reportFilters['date'] }}" max="{{ $today->format('Y-m-d') }}" required>
                <button type="submit" class="report-button">Tampilkan</button>
            </form>
            <button type="button" class="report-button report-print-button" onclick="window.print()">Cetak PDF</button>
        </div>
    </header>

    <dl class="report-print-totals">
        <div><dt>Total subtotal produk</dt><dd>Rp {{ number_format($report['revenue'], 0, ',', '.') }}</dd></div>
        <div><dt>Pesanan lunas</dt><dd>{{ number_format($report['count'], 0, ',', '.') }}</dd></div>
        <div><dt>Unit parfum</dt><dd>{{ number_format($report['units'], 0, ',', '.') }}</dd></div>
    </dl>

    <figure class="sales-trend">
        <figcaption>Tren subtotal produk dari pesanan lunas</figcaption>
        <p class="sales-ranking-note">Subtotal produk sebelum ongkir dan pengembalian dana parsial.</p>
        @if(!$report['count'])
            <p class="sales-empty">Belum ada pesanan lunas pada periode ini.</p>
        @endif
        @php
            $revenueTrend = array_column($report['trend_buckets'], 'revenue');
        @endphp
        @include('admin.sales-line', ['values' => $revenueTrend, 'peak' => max([1, ...$revenueTrend])])
        <ul class="sales-trend-values" aria-label="Subtotal dan pesanan per interval">
            @foreach($report['trend_buckets'] as $bucket)
                <li>
                    <span>{{ $bucket['label'] }}</span>
                    <strong>Rp {{ number_format($bucket['revenue'], 0, ',', '.') }}</strong>
                    <small>{{ $bucket['count'] }} pesanan</small>
                </li>
            @endforeach
        </ul>
    </figure>

    <div class="sales-products">
        <h3 id="sales-products-title">Penjualan per parfum</h3>
        @php
            $ranking = collect($report['ranking']);
            $catalogRanking = $ranking->where('status', 'Aktif');
            $best = $ranking->first();
            $lowest = $catalogRanking->last();
        @endphp
        @if($best && $best['units'])
            <dl class="sales-insights">
                <div>
                    <dt>Terlaris</dt>
                    <dd>{{ $best['name'] }} · {{ $best['units'] }} unit</dd>
                </div>
                @if($lowest)
                    @php($lowestGroup = $catalogRanking->where('units', $lowest['units']))
                    <div>
                        <dt>{{ $lowest['units'] ? 'Terendah di katalog aktif' : 'Parfum aktif belum terjual' }}</dt>
                        <dd>{{ $lowestGroup->count() === 1 ? $lowest['name'] : $lowestGroup->count().' parfum' }} · {{ $lowest['units'] }} unit</dd>
                    </div>
                @endif
            </dl>
        @endif
        <p class="sales-ranking-note">Diurutkan berdasarkan unit terjual. Grafik setiap parfum memakai skala unit yang sama.</p>
        <div class="sales-ranking-scroll" role="region" tabindex="0" aria-labelledby="sales-products-title">
        <table aria-labelledby="sales-products-title">
            <thead>
                <tr>
                    <th scope="col">Parfum</th>
                    <th scope="col">Unit</th>
                    <th scope="col">Pesanan</th>
                    <th scope="col">Subtotal</th>
                    <th scope="col">Tren unit</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['ranking'] as $productSales)
                    <tr>
                        <th scope="row">{{ $productSales['name'] }}<small>{{ $productSales['status'] }}</small></th>
                        <td>
                            {{ number_format($productSales['units'], 0, ',', '.') }}
                            @if($report['units'])
                                <small class="sales-unit-share">{{ number_format(100 * $productSales['units'] / $report['units'], 1, ',', '.') }}%</small>
                            @endif
                        </td>
                        <td>{{ number_format($productSales['orders'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($productSales['revenue'], 0, ',', '.') }}</td>
                        <td class="sales-spark">
                            @include('admin.sales-line', ['values' => $productSales['trend'], 'peak' => $report['unit_peak']])
                            <small>{{ implode(' · ', $productSales['trend']) }}</small>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada produk untuk ditampilkan.</td></tr>
                @endforelse
            </tbody>
            @if($report['products'])
                <tfoot>
                    <tr>
                        <th scope="row">Total rincian</th>
                        <td>{{ number_format($report['units'], 0, ',', '.') }}</td>
                        <td></td>
                        <td>Rp {{ number_format(array_sum(array_column($report['products'], 'revenue')), 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            @endif
        </table>
        </div>
    </div>

    <div class="sales-products sales-daily">
        <h3 id="sales-daily-title">Rincian penjualan harian</h3>
        @if($report['daily'])
            <div class="sales-daily-scroll" tabindex="0" role="region" aria-labelledby="sales-daily-title">
                <table aria-labelledby="sales-daily-title">
                    <thead>
                        <tr>
                            <th scope="col">Parfum</th>
                            <th scope="col">Unit</th>
                            <th scope="col">Pesanan</th>
                            <th scope="col">Subtotal</th>
                        </tr>
                    </thead>
                    @foreach($report['daily'] as $day)
                        <tbody>
                            <tr class="sales-day-total">
                                <th scope="rowgroup">{{ $day['label'] }}</th>
                                <td>{{ number_format($day['units'], 0, ',', '.') }}</td>
                                <td>{{ number_format($day['count'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($day['revenue'], 0, ',', '.') }}</td>
                            </tr>
                            @forelse($day['products'] as $productSales)
                                <tr>
                                    <th scope="row">{{ $productSales['name'] }}</th>
                                    <td>{{ number_format($productSales['units'], 0, ',', '.') }}</td>
                                    <td>{{ number_format($productSales['orders'], 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($productSales['revenue'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4">Rincian parfum tidak tersedia pada nota hari ini.</td></tr>
                            @endforelse
                        </tbody>
                    @endforeach
                </table>
            </div>
        @else
            <p class="sales-empty">Belum ada rincian harian pada periode ini.</p>
        @endif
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
