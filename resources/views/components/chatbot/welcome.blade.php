{{-- Welcome — cuma tampil kalau belum ada pesan sama sekali --}}
<template x-if="messages.length === 0">
  <div class="flex flex-col gap-1 max-w-[78%]">
    <div class="text-xs text-gray-400 font-medium flex items-center gap-1.5">
      <span class="text-[#0F766E]">✨</span> Pena — Asisten AI Penahero
    </div>
    <div class="bg-[#F8F9FA] rounded-2xl rounded-tl-sm px-5 py-4 text-gray-700 text-[15px] leading-relaxed">
      Assalamualaikum! hero👋 Ceritakan aroma, suasana, atau momen favoritmu, dan insyallah pena akan membantu
      menemukan
      parfum Penahero
      yang cocok dengan aktivitas mu.
    </div>
  </div>
</template>