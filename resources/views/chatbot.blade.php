@extends('layouts.chatbot')

@section('title', 'Konsultasi AI')

@section('content')

  @include('components.chatbot.header')

  <div class="flex-1 flex items-start justify-center px-4 pb-6">

    <div
      class="w-full max-w-[860px] bg-white rounded-[32px] shadow-[0_8px_40px_rgba(6,78,59,0.10)] overflow-hidden flex flex-col"
      style="height:80vh" x-data="chatbot()" x-init="init()">

      @include('components.chatbot.message')

      @include('components.chatbot.input')

      @include('components.chatbot.delete')
      @push('scripts')
        <script>
          window.chatbotConfig = {
            endpoint: "{{ route('chatbot.message') }}"
          };
        </script>

        <script src="{{ secure_asset('js/chatbot.js') }}"></script>
      @endpush
    </div>

  </div>

@endsection