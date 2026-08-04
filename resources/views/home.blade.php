@extends('layouts.main')

@section('title', 'Beranda')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    @endpush
    @push('scripts')
        <script src="{{ asset('js/home.js') }}"></script>
    @endpush
    @include('components.home.hero')
    @include('components.home.brand')
    @include('components.home.ai-consul')
    @include('components.home.collection')
    @include('components.home.bestseller')


@endsection