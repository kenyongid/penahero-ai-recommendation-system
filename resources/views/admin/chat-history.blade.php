@extends('layouts.admin')
@section('title', 'Riwayat Chat — Penahero Admin')

@section('content')

<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="font-serif text-2xl font-semibold text-[#064E3B]">Riwayat Konsultasi AI</h1>
    <p class="text-sm text-gray-400 mt-1">{{ $chats->total() }} percakapan tercatat</p>
  </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full admin-record-table" role="table" aria-label="Riwayat konsultasi">
      <thead role="rowgroup"><tr class="bg-gray-50 text-left" role="row">
        <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-gray-400">Session</th>
        <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-gray-400">Pertanyaan User</th>
        <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-gray-400">Respons AI</th>
        <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-gray-400">Tanggal</th>
      </tr></thead>
      <tbody class="divide-y divide-gray-50" role="rowgroup">
        @forelse($chats as $chat)
        <tr class="hover:bg-gray-50/50 transition-colors admin-record" role="row">
          <td class="px-6 py-4" role="cell">
            <span class="admin-record-label" aria-hidden="true">Sesi</span>
            <span class="font-mono text-[10px] bg-emerald-50 text-[#0F766E] px-2 py-1 rounded-full">{{ substr($chat->session_id, 0, 8) }}...</span>
          </td>
          <td class="px-6 py-4 text-sm text-gray-700 max-w-[220px] admin-record-full" role="cell">
            <span class="admin-record-label" aria-hidden="true">Pertanyaan</span>
            <p class="admin-chat-text">{{ $chat->user_query }}</p>
          </td>
          <td class="px-6 py-4 text-sm text-gray-500 max-w-[260px] admin-record-full" role="cell">
            <details class="admin-chat-response">
              <summary>Baca respons</summary>
              <p class="admin-chat-text">{{ $chat->system_response }}</p>
            </details>
            @if($chat->recommendations)
            <div class="flex flex-wrap gap-1 mt-1.5">
              @foreach($chat->recommendations as $rec)
              <span class="text-[10px] px-2 py-0.5 rounded-full bg-[#F5EAD0] text-[#9B7424]">{{ $rec['name'] }}</span>
              @endforeach
            </div>
            @endif
          </td>
          <td class="px-6 py-4 text-xs text-gray-600" role="cell">
            <span class="admin-record-label" aria-hidden="true">Tanggal</span>
            {{ $chat->created_at->format('d M Y, H:i') }}
          </td>
        </tr>
        @empty
        <tr><td colspan="4" class="px-6 py-16 text-center text-gray-400">
          <div class="text-4xl mb-3">💬</div>
          <p>Belum ada riwayat percakapan.</p>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($chats->hasPages())
  <div class="admin-list-heading">
    <span class="text-xs text-gray-400">{{ $chats->firstItem() }}–{{ $chats->lastItem() }} dari {{ $chats->total() }}</span>
    <div class="flex gap-2">
      @if(!$chats->onFirstPage())
        <a href="{{ $chats->previousPageUrl() }}" class="report-button">Sebelumnya</a>
      @endif
      @if($chats->hasMorePages())
        <a href="{{ $chats->nextPageUrl() }}" class="report-button">Berikutnya</a>
      @endif
    </div>
  </div>
  @endif
</div>

@endsection
