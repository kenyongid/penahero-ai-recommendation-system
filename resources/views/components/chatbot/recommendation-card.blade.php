{{-- Recommendation Cards --}}
<template x-if="msg.recommendations && msg.recommendations.length">
  <div class="mt-4 flex flex-col gap-2.5">

    <template x-for="rec in msg.recommendations" :key="rec.slug">
      <a :href="rec.url"
        class="flex items-center gap-3 bg-white rounded-xl border border-gray-200 p-3 hover:border-[#0F766E] hover:shadow transition">

        {{-- Image --}}
        <div class="w-14 h-16 rounded-lg overflow-hidden flex-shrink-0">

          <template x-if="rec.image">
            <img :src="rec.image" :alt="rec.name" class="w-full h-full object-cover">
          </template>

          <template x-if="!rec.image">
            <div class="w-full h-full bg-gradient-to-b" :class="rec.gradient_class"></div>
          </template>

        </div>

        {{-- Info --}}
        <div class="flex-1 min-w-0">
          <div class="font-serif font-semibold text-[#064E3B]" x-text="rec.name"></div>
          <div class="text-xs text-gray-500" x-text="rec.fragrance_family"></div>
          <div class="text-xs text-emerald-700 mt-1" x-text="rec.reason"></div>
        </div>

        <div class="text-gray-400 text-xl flex-shrink-0">→</div>

      </a>
    </template>

  </div>
</template>

{{-- Suggestion Chips --}}
<template x-if="msg.chips && msg.chips.length && i === messages.length - 1">
  <div class="mt-4 flex flex-wrap gap-2">
    <template x-for="chip in msg.chips" :key="chip">
      <button @click="sendChip(chip)"
        class="px-4 py-2 rounded-full border border-[#0F766E]/30 text-[#0F766E] bg-white hover:bg-emerald-50 transition"
        x-text="chip">
      </button>
    </template>
  </div>
</template>