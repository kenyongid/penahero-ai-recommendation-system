<div class="chat-reset" x-data="{ confirming: false }" x-show="messages.length > 0" x-cloak>
    <button class="chat-reset-button" type="button" :aria-expanded="confirming.toString()"
        aria-controls="chat-reset-confirmation" @click="confirming = !confirming" :disabled="loading">Obrolan baru</button>
    <div id="chat-reset-confirmation" class="chat-reset-panel" x-show="confirming" x-cloak
        @click.outside="confirming = false" @keydown.escape.stop="confirming = false">
        <p>Mulai dari awal dan kosongkan obrolan di browser ini? Salinan di server dihapus setelah 30 hari.</p>
        <p class="chat-reset-error" x-show="resetError" role="alert" x-text="resetError"></p>
        <div>
            <button type="button" @click="clearChat()" :disabled="loading">Mulai baru</button>
            <button type="button" @click="confirming = false">Batal</button>
        </div>
    </div>
</div>
