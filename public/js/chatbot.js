const STORAGE_KEY_MESSAGES = 'penahero_chat_messages';
const STORAGE_KEY_STEP = 'penahero_chat_step';
const STORAGE_KEY_PRODUCT_SLUG = 'penahero_chat_product_slug';

function chatbot() {
  return {
    messages: [],
    inputText: '',
    loading: false,
    step: 0,
    productSlug: null, 
    init() {
      
      this.restoreFromSession();

    
      const urlParams = new URLSearchParams(window.location.search);
      const product = urlParams.get('product');

    
      if (product && product !== this.productSlug) {
        this.productSlug = product;
        this.step = 1;
        this.fetchProductIntro(product);
      } else {
        this.scrollToBottom();
      }
    },

    // ─────────────────────────────────────────
    // PERSISTENCE — simpan & pulihkan state chat
    // ─────────────────────────────────────────

    restoreFromSession() {
      try {
        const savedMessages = sessionStorage.getItem(STORAGE_KEY_MESSAGES);
        if (savedMessages) {
          this.messages = JSON.parse(savedMessages);
        }

        const savedStep = sessionStorage.getItem(STORAGE_KEY_STEP);
        if (savedStep !== null) {
          this.step = parseInt(savedStep, 10) || 0;
        }

        const savedProductSlug = sessionStorage.getItem(STORAGE_KEY_PRODUCT_SLUG);
        if (savedProductSlug) {
          this.productSlug = savedProductSlug;
        }
      } catch (e) {
        console.warn('Gagal restore chat dari session, mulai baru.', e);
        this.messages = [];
      }
    },

    persistToSession() {
      try {
        sessionStorage.setItem(STORAGE_KEY_MESSAGES, JSON.stringify(this.messages));
        sessionStorage.setItem(STORAGE_KEY_STEP, String(this.step));
        if (this.productSlug) {
          sessionStorage.setItem(STORAGE_KEY_PRODUCT_SLUG, this.productSlug);
        }
      } catch (e) {
        console.warn('Gagal simpan chat ke session.', e);
      }
    },

    clearChat() {
      sessionStorage.removeItem(STORAGE_KEY_MESSAGES);
      sessionStorage.removeItem(STORAGE_KEY_STEP);
      sessionStorage.removeItem(STORAGE_KEY_PRODUCT_SLUG);
      this.messages = [];
      this.step = 0;
      this.productSlug = null;
      window.location.href = window.location.pathname;
    },

    // ─────────────────────────────────────────
    // PRODUCT INTRO 
    // ─────────────────────────────────────────

    async fetchProductIntro(slug) {
      this.loading = true;
      this.scrollToBottom();

      try {
        const res = await fetch(window.chatbotConfig.endpoint, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          },
          body: JSON.stringify({
            message: '__product_intro__',
            product_slug: slug,
          }),
        });

       
        const data = await res.json();
        this.loading = false;

        this.messages.push({
          role: 'bot',
          text: data.message,
          chips: data.chips || ['Untuk Saya', 'Sebagai Hadiah'],
          recommendations: data.recommendations || null,

        });
        console.log(data.recommendations);
        this.persistToSession();
        this.scrollToBottom();
      } catch (e) {
        this.loading = false;
        this.messages.push({
          role: 'bot',
          text: 'Aku lihat kamu tertarik dengan salah satu parfum kita! Parfum ini cocok untuk kamu sendiri atau sebagai hadiah?',
          chips: ['Untuk Saya', 'Sebagai Hadiah'],
        });
        this.persistToSession();
        this.scrollToBottom();
      }
      
    },

    // ─────────────────────────────────────────
    // KIRIM PESAN
    // ─────────────────────────────────────────

    async sendMessage() {
      const text = this.inputText.trim();
      if (!text || this.loading) return;
      this.inputText = '';
      document.getElementById('chatInput').style.height = 'auto';
      await this.processMessage(text);
    },

    async sendChip(text) {
      if (this.loading) return;
      await this.processMessage(text);
    },

    async processMessage(text) {
      this.messages.push({ role: 'user', text });
      this.persistToSession();
      this.loading = true;
      this.scrollToBottom();

      try {
        const res = await fetch(window.chatbotConfig.endpoint, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          },
          body: JSON.stringify({
            message: text,
            step: this.step,
            product_slug: this.productSlug,
          }),
        });

       const data = await res.json();
        console.log("Response API:", data);
        console.log("Recommendations:", data.recommendations);

        await new Promise(r => setTimeout(r, 900 + Math.random() * 400));

        this.loading = false;
        this.step = data.next_step ?? this.step;

       this.messages.push({
          id: Date.now() + Math.random(),
          role: 'bot',
          text: data.message,
          chips: data.chips || [],
          recommendations: data.recommendations ?? []
      });
        this.persistToSession();
        this.scrollToBottom();

      } catch (e) {
        this.loading = false;
        this.messages.push({
          role: 'bot',
          text: 'Maaf, terjadi kesalahan. Silakan coba lagi.',
        });
        this.persistToSession();
      }
    },

    scrollToBottom() {
      this.$nextTick(() => {
        const el = document.getElementById('chatMessages');
        if (el) el.scrollTop = el.scrollHeight;
      });
    },
  };
}