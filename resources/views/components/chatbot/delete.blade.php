<div x-data="{ confirming: false }" class="absolute bottom-4 right-4 z-20">


  <button x-show="!confirming" @click="confirming = true" class="flex items-center justify-center w-10 h-10 rounded-full bg-white/90 backdrop-blur-sm
           border border-gray-200 text-gray-400 shadow-sm
           hover:text-red-500 hover:border-red-200 transition-all">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
    </svg>
  </button>


  <div x-show="confirming" x-cloak x-transition:enter="transition ease-out duration-150"
    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
    @click.outside="confirming = false"
    class="flex items-center gap-1.5 bg-white rounded-full border border-gray-200 shadow-lg pl-3 pr-1.5 py-1.5 whitespace-nowrap">
    <span class="text-xs text-gray-500">Hapus obrolan?</span>

    <button @click="clearChat()"
      class="text-xs font-medium text-white bg-red-500 hover:bg-red-600 rounded-full px-3 py-1.5 transition-colors">
      Ya
    </button>
    <button @click="confirming = false"
      class="text-xs font-medium text-gray-500 hover:text-gray-700 px-2 py-1.5 transition-colors">
      Batal
    </button>
  </div>

</div>