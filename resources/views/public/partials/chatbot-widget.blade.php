{{-- WIDGET FLOATING CUSTOMER SERVICE LAYANAN WARGA (KANTOR KECAMATAN MALLUSETASI) --}}
<div 
    x-data="simalluChatbot()"
    x-init="initChat()"
    class="relative"
    data-service="SiMallu Bot"
>
    <!-- ============================================================ -->
    <!-- 1. FLOATING ACTION BUTTON (POJOK KANAN BAWAH)                 -->
    <!-- ============================================================ -->
    <div class="fixed bottom-6 right-6 z-50 flex items-center gap-3">
        <!-- Floating Tooltip / Speech Bubble (Muncul saat chat tertutup) -->
        <div 
            x-show="!isOpen && showTooltip" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="hidden sm:flex items-center gap-3 bg-white border border-slate-200/90 text-slate-800 text-xs font-semibold py-2.5 px-4 rounded-2xl shadow-xl shadow-slate-900/10 cursor-pointer hover:border-slate-300 transition-all"
            @click="toggleChat()"
        >
            <i class="fa-solid fa-headset text-sm text-[#0B2247] shrink-0"></i>
            <div>
                <p class="font-bold text-slate-900 leading-tight">SiMallu Bot</p>
                <p class="text-[11px] text-slate-500 leading-tight">Layanan Bantuan Warga Mallusetasi</p>
            </div>
            <button 
                type="button" 
                @click.stop="dismissTooltip()" 
                class="text-slate-400 hover:text-slate-600 ml-1 text-sm leading-none p-0.5 rounded"
                title="Tutup pesan"
            >&times;</button>
        </div>

        <!-- Tombol Utama Floating CS (Executive Government Navy) -->
        <button 
            type="button"
            id="simalluBotFab"
            @click="toggleChat()"
            class="group relative w-14 h-14 sm:w-15 sm:h-15 rounded-full bg-[#0B2247] hover:bg-[#081833] text-white shadow-xl shadow-[#0B2247]/30 flex items-center justify-center hover:scale-105 active:scale-95 transition-all duration-300 focus:outline-none cursor-pointer border-2 border-white/20"
            :class="{ 'ring-4 ring-[#0B2247]/20': isOpen }"
            aria-label="Buka Layanan Warga SiMallu Bot"
        >
            <!-- Icon Chat / Close -->
            <template x-if="!isOpen">
                <div class="flex items-center justify-center">
                    <i class="fa-solid fa-headset text-xl text-white group-hover:scale-110 transition-transform"></i>
                </div>
            </template>
            <template x-if="isOpen">
                <div class="flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-xl text-white"></i>
                </div>
            </template>
        </button>
    </div>

    <!-- ============================================================ -->
    <!-- 2. JENDELA CHAT (FLYOUT KANAN BAWAH)                         -->
    <!-- ============================================================ -->
    <div 
        x-show="isOpen" 
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-8 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 translate-y-8 scale-95"
        class="fixed bottom-24 inset-x-3 sm:inset-x-auto sm:right-6 z-50 sm:w-[430px] max-h-[640px] h-[85vh] sm:h-[620px] flex flex-col bg-white rounded-3xl shadow-2xl shadow-slate-900/20 border border-slate-200/90 overflow-hidden"
    >
        <!-- Header Jendela Chat: Executive Government Look -->
        <div class="bg-[#0B2247] text-white p-4 sm:px-5 sm:py-4 flex items-center justify-between border-b border-white/10 shrink-0">
            <!-- Identitas Layanan (Resmi Pemerintah) -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/15 p-1 flex items-center justify-center shrink-0 shadow-inner">
                    <img 
                        src="{{ asset('images/logo-barru.png') }}" 
                        alt="Logo Kabupaten Barru" 
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >
                    <div style="display:none;" class="w-full h-full items-center justify-center text-amber-400 text-sm">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-sm text-white tracking-tight leading-none">
                            SiMallu Bot
                        </h3>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 text-[9px] font-semibold">
                            <i class="fa-solid fa-check text-[8px]"></i> Online
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-300 mt-1 leading-none font-normal">
                        Layanan Warga Kecamatan Mallusetasi
                    </p>
                </div>
            </div>

            <!-- Aksi Header: Reset & Tutup -->
            <div class="flex items-center gap-1">
                <!-- Tombol Mulai Ulang / Bersihkan Percakapan -->
                <button 
                    type="button" 
                    @click="clearChat()" 
                    class="w-8 h-8 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 flex items-center justify-center transition-colors cursor-pointer"
                    title="Mulai Percakapan Baru"
                >
                    <i class="fa-solid fa-rotate-left text-xs"></i>
                </button>

                <!-- Tombol Tutup Chat -->
                <button 
                    type="button" 
                    @click="isOpen = false" 
                    class="w-8 h-8 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 flex items-center justify-center transition-colors cursor-pointer"
                    title="Tutup Chat"
                >
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        </div>

        <!-- Body Area: Daftar Pesan & Quick Prompts -->
        <div 
            id="simallu-chat-messages" 
            class="flex-1 p-4 overflow-y-auto space-y-4 bg-slate-50/70"
        >
            <!-- Welcome Box (Muncul saat belum ada percakapan) -->
            <template x-if="messages.length === 0">
                <div class="space-y-4">
                    <!-- Sambutan Resmi -->
                    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-xs space-y-2.5">
                        <div class="flex items-center gap-2 text-slate-900 text-xs font-bold">
                            <span class="w-6 h-6 rounded-lg bg-[#0B2247] text-white flex items-center justify-center text-[10px]">
                                <i class="fa-solid fa-headset"></i>
                            </span>
                            <span>Tabe' Puang, Layanan Warga Mallusetasi</span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Tabe' Puang! Siap ka' bantu ki' seputar pengurusan surat online, izin fasilitas, aduan warga, atau informasi seputar Kecamatan Mallusetasi. Aga bisa dibantu ki' Puang? Tulis mi pertanyaan ta' di bawah di'.
                        </p>
                    </div>

                    <!-- Topik Cepat Layanan -->
                    <div class="space-y-2">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block px-1">
                            Layanan Yang Sering Ditanyakan:
                        </span>
                        <div class="grid grid-cols-1 gap-1.5">
                            <template x-for="prompt in quickPrompts" :key="prompt.text">
                                <button 
                                    type="button" 
                                    @click="sendQuickPrompt(prompt.text)" 
                                    class="text-left px-3.5 py-2.5 rounded-xl bg-white hover:bg-slate-100/80 border border-slate-200/80 hover:border-slate-300 text-xs font-medium text-slate-700 hover:text-[#0B2247] transition-all shadow-2xs flex items-center justify-between group cursor-pointer"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <i :class="prompt.icon" class="text-[#0B2247] text-xs shrink-0"></i>
                                        <span x-text="prompt.text"></span>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-300 group-hover:text-[#0B2247] transition-colors"></i>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Render Percakapan -->
            <template x-for="(msg, index) in messages" :key="index">
                <div 
                    class="flex flex-col"
                    :class="msg.role === 'user' ? 'items-end' : 'items-start'"
                >
                    <div class="flex items-start gap-2.5 max-w-[88%]">
                        <!-- Avatar Petugas Layanan -->
                        <template x-if="msg.role === 'assistant'">
                            <div class="w-7 h-7 rounded-lg bg-[#0B2247] text-white flex items-center justify-center shrink-0 mt-0.5 shadow-2xs">
                                <i class="fa-solid fa-headset text-xs"></i>
                            </div>
                        </template>

                        <div>
                            <!-- Bubble Pesan -->
                            <div 
                                class="p-3.5 rounded-2xl text-xs leading-relaxed shadow-xs"
                                :class="msg.role === 'user' 
                                    ? 'bg-[#0B2247] text-white rounded-tr-sm font-normal' 
                                    : 'bg-white border border-slate-200/90 text-slate-800 rounded-tl-sm'"
                                x-html="renderMessage(msg.content)"
                            ></div>

                            <!-- Kartu Aksi Navigasi Cepat & Auto-Redirect (Jika Terdeteksi) -->
                            <template x-if="msg.role === 'assistant' && msg.action">
                                <div class="mt-2.5 p-3 rounded-2xl bg-white border border-blue-200/90 shadow-sm space-y-2.5 max-w-[320px]">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs shrink-0">
                                            <i :class="msg.action.icon || 'fa-solid fa-arrow-up-right-from-square'"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-xs text-slate-900 leading-tight truncate" x-text="msg.action.label"></p>
                                        </div>
                                    </div>

                                    <template x-if="msg.action.description">
                                        <p class="text-[11px] text-slate-500 leading-snug" x-text="msg.action.description"></p>
                                    </template>

                                    <!-- Countdown Banner Otomatis Mengantar (Jika diminta antarkan) -->
                                    <template x-if="msg.action.auto_redirect && msg.action.countdown > 0">
                                        <div class="flex items-center justify-between p-2 rounded-xl bg-blue-50 border border-blue-200 text-[11px] text-blue-900 font-medium">
                                            <span class="flex items-center gap-1.5">
                                                <i class="fa-solid fa-compass animate-spin text-blue-600"></i>
                                                <span>Mengantar dalam <strong class="font-black text-blue-800" x-text="msg.action.countdown"></strong> detik...</span>
                                            </span>
                                            <button 
                                                type="button" 
                                                @click.stop="cancelRedirect(msg)" 
                                                class="px-2 py-0.5 rounded-lg bg-white hover:bg-rose-50 text-rose-600 font-bold text-[10px] border border-rose-200 transition-colors shadow-2xs cursor-pointer"
                                            >Batal</button>
                                        </div>
                                    </template>

                                    <!-- Tombol Buka Halaman Langsung -->
                                    <a 
                                        :href="msg.action.url" 
                                        @click="cancelRedirect(msg)"
                                        class="w-full py-2 px-3 rounded-xl bg-[#0B2247] hover:bg-[#081833] text-white text-xs font-bold flex items-center justify-center gap-2 transition-all shadow-xs hover:shadow cursor-pointer"
                                    >
                                        <span x-text="msg.action.label"></span>
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </a>
                                </div>
                            </template>

                            <!-- Waktu & Label -->
                            <div 
                                class="text-[10px] text-slate-400 mt-1 px-1 flex items-center gap-1.5"
                                :class="msg.role === 'user' ? 'justify-end' : 'justify-start'"
                            >
                                <span x-text="msg.time"></span>
                                <template x-if="msg.role === 'assistant'">
                                    <span class="text-slate-400">(Petugas Layanan)</span>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Typing Indicator (Natural, tanpa kata sistem) -->
            <div x-show="isLoading" x-cloak class="flex items-start gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-[#0B2247] text-white flex items-center justify-center shrink-0 mt-0.5 shadow-2xs">
                    <i class="fa-solid fa-headset text-xs"></i>
                </div>
                <div class="p-3 rounded-2xl bg-white border border-slate-200/90 text-slate-600 text-xs rounded-tl-sm shadow-xs flex items-center gap-2.5">
                    <span class="text-slate-500 font-medium">Sedang mengetik balasan</span>
                    <span class="flex gap-1 items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 animate-bounce"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 animate-bounce" style="animation-delay: 0.15s"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 animate-bounce" style="animation-delay: 0.3s"></span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Footer Input Area -->
        <div class="p-3.5 bg-white border-t border-slate-200/80 shrink-0 space-y-2">
            <form @submit.prevent="sendMessage()" class="flex items-center gap-2">
                <input 
                    type="text" 
                    x-model="inputMessage" 
                    placeholder="Tulis ki' pertanyaan ta' di sini..." 
                    class="flex-1 px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-[#0B2247] focus:ring-2 focus:ring-[#0B2247]/10 outline-none transition-all"
                    :disabled="isLoading"
                >
                <button 
                    type="submit" 
                    class="w-10 h-10 rounded-xl bg-[#0B2247] hover:bg-[#081833] text-white flex items-center justify-center shadow-sm disabled:opacity-40 transition-all cursor-pointer shrink-0"
                    :disabled="isLoading || !inputMessage.trim()"
                    title="Kirim Pesan"
                >
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                </button>
            </form>

            <div class="flex items-center justify-between text-[10px] text-slate-400 px-1">
                <span>SiMallu Bot - Kantor Camat Mallusetasi</span>
                <span class="inline-flex items-center gap-1 text-slate-500">
                    Pelayanan Bantuan Warga
                </span>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- SCRIPT LOGIC                                                 -->
<!-- ============================================================ -->
<script>
function simalluChatbot() {
    return {
        isOpen: false,
        showTooltip: true,
        tooltipTimer: null,
        isLoading: false,
        inputMessage: '',
        messages: [],
        quickPrompts: [
            { text: 'Apa syarat pengurusan rekomendasi nikah?', icon: 'fa-regular fa-file-lines' },
            { text: 'Bagaimana izin pakai fasilitas umum di Mallusetasi?', icon: 'fa-solid fa-landmark' },
            { text: 'Cara menyampaikan aduan dan aspirasi warga?', icon: 'fa-solid fa-bullhorn' },
            { text: 'Bagaimana cara melacak status surat online?', icon: 'fa-solid fa-magnifying-glass' },
            { text: 'Jam operasional & kontak kantor kecamatan', icon: 'fa-regular fa-clock' }
        ],

        initChat() {
            try {
                const saved = sessionStorage.getItem('simallu_chat_history');
                if (saved) {
                    this.messages = JSON.parse(saved);
                }
            } catch (e) {}

            this.tooltipTimer = setTimeout(() => {
                this.showTooltip = false;
            }, 10000);
        },

        dismissTooltip() {
            this.showTooltip = false;
            if (this.tooltipTimer) {
                clearTimeout(this.tooltipTimer);
                this.tooltipTimer = null;
            }
        },

        toggleChat() {
            this.isOpen = !this.isOpen;
            if (this.isOpen) {
                this.dismissTooltip();
                this.$nextTick(() => {
                    this.scrollToBottom();
                });
            }
        },

        sendQuickPrompt(text) {
            this.inputMessage = text;
            this.sendMessage();
        },

        clearChat() {
            this.messages = [];
            try {
                sessionStorage.removeItem('simallu_chat_history');
            } catch(e) {}
        },

        sendMessage() {
            const text = this.inputMessage.trim();
            if (!text || this.isLoading) return;

            const nowTime = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });

            this.messages.push({
                role: 'user',
                content: text,
                time: nowTime
            });

            this.inputMessage = '';
            this.isLoading = true;
            this.$nextTick(() => this.scrollToBottom());

            const payload = {
                messages: this.messages.map(m => ({
                    role: m.role,
                    content: m.content
                }))
            };

            fetch('{{ route("chatbot.chat") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                this.isLoading = false;
                if (data.status && data.reply) {
                    const newMsg = {
                        role: 'assistant',
                        content: data.reply,
                        time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }),
                        action: data.action ? {
                            ...data.action,
                            countdown: data.action.auto_redirect ? 4 : 0,
                            timer: null
                        } : null
                    };

                    this.messages.push(newMsg);
                    this.saveHistory();

                    // Jalankan auto-redirect jika pengguna meminta dibukakan / diantarkan ke halaman
                    if (newMsg.action && newMsg.action.auto_redirect) {
                        this.startAutoRedirect(newMsg);
                    }
                } else {
                    this.messages.push({
                        role: 'assistant',
                        content: data.message || 'Mohon maaf, layanan sedang ramai saat ini. Silakan coba kirim kembali pesan Anda beberapa saat lagi.',
                        time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }),
                        action: null
                    });
                }
                this.$nextTick(() => this.scrollToBottom());
            })
            .catch(err => {
                this.isLoading = false;
                this.messages.push({
                    role: 'assistant',
                    content: 'Mohon maaf, pesan belum terkirim. Silakan periksa koneksi internet Anda dan coba kembali.',
                    time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }),
                    action: null
                });
                this.$nextTick(() => this.scrollToBottom());
            });
        },

        startAutoRedirect(msg) {
            if (!msg.action || !msg.action.auto_redirect) return;
            msg.action.timer = setInterval(() => {
                if (!msg.action || !msg.action.auto_redirect) {
                    if (msg.action?.timer) clearInterval(msg.action.timer);
                    return;
                }
                msg.action.countdown--;
                if (msg.action.countdown <= 0) {
                    clearInterval(msg.action.timer);
                    msg.action.auto_redirect = false;
                    window.location.href = msg.action.url;
                }
            }, 1000);
        },

        cancelRedirect(msg) {
            if (msg.action) {
                msg.action.auto_redirect = false;
                if (msg.action.timer) {
                    clearInterval(msg.action.timer);
                    msg.action.timer = null;
                }
            }
        },

        saveHistory() {
            try {
                // Jangan simpan pointer timer ke session storage
                const trimmed = this.messages.slice(-20).map(m => {
                    if (m.action) {
                        const copy = { ...m.action };
                        delete copy.timer;
                        return { ...m, action: copy };
                    }
                    return m;
                });
                sessionStorage.setItem('simallu_chat_history', JSON.stringify(trimmed));
            } catch (e) {}
        },

        scrollToBottom() {
            const container = document.getElementById('simallu-chat-messages');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        },

        renderMessage(text) {
            if (!text) return '';
            let escaped = text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');

            // Bold: **text**
            escaped = escaped.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

            // Bullets • or -
            escaped = escaped.replace(/^[\s]*[•\-\*]\s+(.*)$/gm, '<li class="ml-4 list-disc my-0.5">$1</li>');

            // Line breaks
            escaped = escaped.replace(/\n/g, '<br>');

            return escaped;
        }
    };
}
</script>
