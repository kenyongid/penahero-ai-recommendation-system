@extends('layouts.chatbot')

@section('title', 'Konsultasi parfum')

@section('content')
    {{-- START Halaman chatbot --}}
    <div class="chat-page" x-data="chatbot()">
        @include('components.chatbot.header')

        <main class="chat-workspace" aria-labelledby="chat-title">
            <section class="chat-panel">
                <header class="chat-panel-heading">
                    <div>
                        <h1 id="chat-title">Konsultasi dengan Pena</h1>
                        <p>Asisten parfum Penahero</p>
                    </div>
                    @include('components.chatbot.delete')
                </header>
                @include('components.chatbot.message')
                @include('components.chatbot.input')
            </section>
        </main>
    </div>
    {{-- END Halaman chatbot --}}

    @push('scripts')
        <script>
            window.chatbotConfig = {
                endpoint: "{{ route('chatbot.message', [], false) }}",
                clearEndpoint: "{{ route('chatbot.clear', [], false) }}"
            };
        </script>
        <script src="{{ asset('js/chatbot.js') }}"></script>
    @endpush
@endsection
