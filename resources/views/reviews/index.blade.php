@extends('layouts.main')

@section('title', 'Kata pelanggan')

@section('content')
    <section class="home-reviews review-directory" aria-labelledby="reviews-title">
        <div class="shop-shell">
            <a class="text-link" href="{{ route('home', $reviewFilters) }}#reviews-title">← Kembali ke beranda</a>
            <h1 id="reviews-title">Kata pelanggan</h1>
            @include('reviews.list', ['filterUrl' => route('reviews.index')])

            @if($reviews->hasPages())
                <nav class="shop-pagination" aria-label="Halaman ulasan">
                    @if($reviews->previousPageUrl())
                        <a class="shop-button secondary" href="{{ $reviews->previousPageUrl() }}">Sebelumnya</a>
                    @endif
                    <span>Halaman {{ $reviews->currentPage() }} dari {{ $reviews->lastPage() }}</span>
                    @if($reviews->nextPageUrl())
                        <a class="shop-button secondary" href="{{ $reviews->nextPageUrl() }}">Berikutnya</a>
                    @endif
                </nav>
            @endif
        </div>
    </section>
@endsection
