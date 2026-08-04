<div class="messages flex-1 overflow-y-auto p-7 flex flex-col gap-5" id="chatMessages">

    @include('components.chatbot.welcome')


    <template x-for="msg in messages" :key="msg.role + '-' + msg.text + '-' + Math.random()">

        <div :class="msg.role === 'user'
                ? 'self-end flex flex-col items-end gap-1 max-w-[72%]'
                : 'flex flex-col gap-1 max-w-[80%]'">

            <div class="text-xs text-gray-400 font-medium" x-text="msg.role === 'user' ? 'Kamu' : '✨ Pena'">
            </div>

            <div :class="msg.role === 'user'
                    ? 'bg-[#0F766E] text-white rounded-2xl rounded-tr-sm px-5 py-4 text-[15px] leading-relaxed'
                    : 'bg-[#F8F9FA] rounded-2xl rounded-tl-sm px-5 py-4 text-gray-700 text-[15px] leading-relaxed'">
                <p x-text="msg.text" class="whitespace-pre-line"></p>
            </div>

            @include('components.chatbot.recommendation-card')

        </div>
    </template>

    @include('components.chatbot.typing')

</div>