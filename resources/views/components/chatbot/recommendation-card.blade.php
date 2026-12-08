<template x-if="msg.recommendations?.length">
    <div class="chat-recommendations">
        <template x-for="rec in msg.recommendations" :key="rec.slug">
            <a :href="rec.url" class="chat-product">
                <div class="chat-product-photo" aria-hidden="true">
                    <template x-if="rec.image"><img :src="rec.image" alt="" loading="lazy"></template>
                </div>
                <div class="chat-product-info">
                    <strong x-text="rec.name"></strong>
                    <span x-text="rec.fragrance_family"></span>
                    <span x-show="rec.reason" x-text="rec.reason"></span>
                </div>
                <span aria-hidden="true">↗</span>
            </a>
        </template>
    </div>
</template>

<template x-if="msg.chips?.length && i === messages.length - 1">
    <div class="chat-chips">
        <template x-for="chip in msg.chips" :key="chip">
            <button type="button" @click="sendChip(chip)" :disabled="loading" x-text="chip"></button>
        </template>
    </div>
</template>
