{{-- START Form pesan chatbot --}}
<form class="chat-composer" @submit.prevent="sendMessage()">
    <label class="sr-only" for="chatInput">Pesan untuk Pena</label>
    <textarea id="chatInput" x-model="inputText" rows="1" maxlength="1000" placeholder="Tulis pesan untuk Pena…"
        @keydown.enter="if (!$event.shiftKey && !$event.isComposing) { $event.preventDefault(); sendMessage() }"></textarea>
    <button class="chat-send" type="submit" :disabled="!inputText.trim() || loading">Kirim</button>
</form>
{{-- END Form pesan chatbot --}}
