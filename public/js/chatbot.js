const STORAGE_KEY_MESSAGES = 'penahero_chat_messages';
const STORAGE_KEY_STEP = 'penahero_chat_step';
const STORAGE_KEY_PRODUCT_SLUG = 'penahero_chat_product_slug';

function chatbot() {
  return {
    messages: [],
    inputText: '',
    loading: false,
    resetError: '',
    step: 0,
    productSlug: null,

    // START Pulihkan sesi chatbot
    init() {
      this.restoreFromSession();
      const product = new URLSearchParams(window.location.search).get('product');

      if (product && (product !== this.productSlug || !this.messages.some(message => message.introFor === product))) {
        this.productSlug = product;
        this.step = 1;
        this.fetchProductIntro(product);
      } else {
        this.scrollToBottom();
      }
    },

    restoreFromSession() {
      try {
        const savedMessages = JSON.parse(sessionStorage.getItem(STORAGE_KEY_MESSAGES) ?? '[]');
        this.messages = Array.isArray(savedMessages) ? savedMessages : [];
        this.step = parseInt(sessionStorage.getItem(STORAGE_KEY_STEP), 10) || 0;
        this.productSlug = sessionStorage.getItem(STORAGE_KEY_PRODUCT_SLUG);
      } catch (error) {
        console.warn('Obrolan sebelumnya tidak dapat dimuat.', error);
      }
    },

    persistToSession() {
      try {
        sessionStorage.setItem(STORAGE_KEY_MESSAGES, JSON.stringify(this.messages));
        sessionStorage.setItem(STORAGE_KEY_STEP, String(this.step));
        if (this.productSlug) {
          sessionStorage.setItem(STORAGE_KEY_PRODUCT_SLUG, this.productSlug);
        } else {
          sessionStorage.removeItem(STORAGE_KEY_PRODUCT_SLUG);
        }
      } catch (error) {
        console.warn('Obrolan tidak dapat disimpan di browser.', error);
      }
    },

    // END Pulihkan sesi chatbot

    request(endpoint, payload) {
      return fetch(endpoint, {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify(payload),
      });
    },

    // START Mulai obrolan baru
    async clearChat() {
      if (this.loading) return;
      this.resetError = '';
      this.loading = true;

      try {
        const response = await this.request(window.chatbotConfig.clearEndpoint, {});
        if (!response.ok) throw new Error('Gagal memulai obrolan baru.');
        this.messages = [];
        this.inputText = '';
        this.step = 0;
        this.productSlug = null;
        this.persistToSession();
        window.location.replace(window.location.pathname);
      } catch {
        this.resetError = 'Obrolan belum bisa diatur ulang. Silakan coba lagi.';
        this.loading = false;
      }
    },

    // END Mulai obrolan baru

    // START Pembuka konsultasi produk
    async fetchProductIntro(slug) {
      this.loading = true;
      this.scrollToBottom();

      try {
        const response = await this.request(window.chatbotConfig.endpoint, {
          message: '__product_intro__',
          product_slug: slug,
        });
        const data = await response.json();
        if (!response.ok || data.error || typeof data.message !== 'string') {
          throw new Error('Pembuka konsultasi belum tersedia.');
        }
        this.messages.push({
          role: 'bot',
          introFor: slug,
          text: data.message,
          chips: data.chips ?? ['Untuk Saya', 'Sebagai Hadiah'],
          recommendations: data.recommendations ?? [],
        });
      } catch {
        this.messages.push({
          role: 'bot',
          text: 'Assalamu’alaikum! Kamu ingin memilih parfum ini untuk dipakai sendiri atau sebagai hadiah?',
          chips: ['Untuk Saya', 'Sebagai Hadiah'],
        });
      } finally {
        this.loading = false;
        this.persistToSession();
        this.scrollToBottom();
      }
    },

    // END Pembuka konsultasi produk

    // START Pesan chatbot
    async sendMessage() {
      const text = this.inputText.trim();
      if (!text || this.loading) return;
      this.inputText = '';
      await this.processMessage(text);
    },

    async sendChip(text) {
      if (!this.loading) await this.processMessage(text);
    },

    async processMessage(text) {
      this.messages.push({ role: 'user', text });
      this.persistToSession();
      this.loading = true;
      this.scrollToBottom();

      try {
        const response = await this.request(window.chatbotConfig.endpoint, {
          message: text,
          step: this.step,
          product_slug: this.productSlug,
        });
        if (response.status === 429) {
          this.messages.push({ role: 'bot', text: 'Batas konsultasi sementara tercapai. Silakan coba lagi nanti.' });
          return;
        }
        const data = await response.json();
        if (!response.ok || typeof data.message !== 'string') throw new Error('Jawaban belum tersedia.');
        this.step = data.next_step ?? this.step;
        this.messages.push({
          role: 'bot',
          text: data.message,
          chips: data.chips ?? [],
          recommendations: data.recommendations ?? [],
        });
      } catch {
        this.messages.push({ role: 'bot', text: 'Pesan belum bisa diproses. Silakan coba lagi.' });
      } finally {
        this.loading = false;
        this.persistToSession();
        this.scrollToBottom();
      }
    },

    // END Pesan chatbot

    scrollToBottom() {
      this.$nextTick(() => {
        const messages = document.getElementById('chatMessages');
        if (messages) messages.scrollTop = messages.scrollHeight;
      });
    },
  };
}
