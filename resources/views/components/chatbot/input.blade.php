{{-- Input Bar --}}
<div class="border-t border-gray-100 px-5 py-4 bg-white flex gap-3 items-end">
  <textarea id="chatInput" x-model="inputText"
    @keydown.enter.prevent="if(!$event.shiftKey && inputText.trim()) sendMessage()" rows="1"
    placeholder="Tulis pesanmu di sini..."
    class="flex-1 resize-none rounded-2xl border-[1.5px] border-gray-200 focus:border-[#0F766E] outline-none px-4 py-3 text-sm text-gray-700 placeholder-gray-400 bg-gray-50 focus:bg-white transition-all max-h-[120px] leading-relaxed"
    style="overflow:hidden"
    oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,120)+'px'"></textarea>
  <button @click="sendMessage()" :disabled="!inputText.trim() || loading"
    class="w-11 h-11 rounded-full bg-[#0F766E] text-white flex items-center justify-center flex-shrink-0 hover:bg-[#064E3B] transition-colors disabled:opacity-40 disabled:cursor-not-allowed">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
    </svg>
  </button>
</div>