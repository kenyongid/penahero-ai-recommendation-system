<div class="chat-messages" id="chatMessages" role="log" aria-label="Percakapan dengan Pena" tabindex="0">
    @include('components.chatbot.welcome')

    <template x-for="(msg, i) in messages" :key="i">
        <article class="chat-message" :class="{ 'chat-message-user': msg.role === 'user' }">
            <div class="chat-sender" x-text="msg.role === 'user' ? 'Kamu' : 'Pena'"></div>
            <p class="chat-message-text" x-text="msg.text"></p>
            @include('components.chatbot.recommendation-card')
        </article>
    </template>

    @include('components.chatbot.typing')
</div>
