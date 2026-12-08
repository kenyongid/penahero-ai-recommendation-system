<template x-if="messages.length === 0 && !loading">
    <section class="chat-welcome">
        <h2>Assalamu’alaikum!</h2>
        <p>Ceritakan aroma yang kamu suka atau momen yang sedang kamu siapkan. Pena akan bantu memilihkan parfum yang cocok.</p>
        <div class="chat-chips" aria-label="Saran pertanyaan">
            @foreach(['Parfum segar untuk kerja', 'Rekomendasi parfum untuk hadiah', 'Aroma lembut untuk sehari-hari'] as $prompt)
                <button type="button" @click="sendChip(@js($prompt))">{{ $prompt }}</button>
            @endforeach
        </div>
    </section>
</template>
