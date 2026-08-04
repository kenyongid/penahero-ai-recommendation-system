{{-- Typing indicator --}}
<div x-show="loading" x-cloak class="flex flex-col gap-1 max-w-[70%]">
    <div class="text-xs text-gray-400">✨ Pena</div>
    <div class="bg-[#F8F9FA] rounded-2xl rounded-tl-sm px-5 py-4 inline-flex items-center gap-1.5">
        <div class="w-2 h-2 rounded-full bg-gray-400 bounce-dot" style="animation-delay:0s"></div>
        <div class="w-2 h-2 rounded-full bg-gray-400 bounce-dot" style="animation-delay:0.2s"></div>
        <div class="w-2 h-2 rounded-full bg-gray-400 bounce-dot" style="animation-delay:0.4s"></div>
    </div>
</div>