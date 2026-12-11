{{--
    Modal Konfirmasi Universal Modern & Elegan - Kecamatan Mallusetasi
    
    Cara Pemanggilan:
    1. Melalui tombol dengan onclick / @click helper:
       showConfirmModal({
           title: 'Hapus Berita',
           message: 'Apakah Anda yakin ingin menghapus artikel ini?',
           formAction: '{{ route('admin.news.destroy', $post->id) }}',
           formMethod: 'DELETE',
           confirmType: 'danger', // 'danger' | 'warning' | 'success' | 'primary'
           confirmText: 'Ya, Hapus Data',
           icon: 'fa-trash-can'
       })
       
    2. Melalui dispatch event Alpine / JS:
       window.dispatchEvent(new CustomEvent('open-confirm-modal', { detail: { ... } }))
--}}

<div 
    x-data="{
        open: false,
        title: 'Konfirmasi Tindakan',
        message: 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
        submessage: '',
        formAction: '',
        formMethod: 'POST',
        confirmText: 'Ya, Lanjutkan',
        confirmType: 'danger', // danger, warning, success, primary
        badgeText: '',
        icon: 'fa-triangle-exclamation',
        onConfirm: null,
        isSubmitting: false,

        initModal(detail) {
            this.title = detail.title || 'Konfirmasi Tindakan';
            this.message = detail.message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            this.submessage = detail.submessage || '';
            this.formAction = detail.formAction || '';
            this.formMethod = (detail.formMethod || 'POST').toUpperCase();
            this.confirmText = detail.confirmText || 'Ya, Lanjutkan';
            this.confirmType = detail.confirmType || 'danger';
            this.icon = detail.icon || (this.confirmType === 'danger' ? 'fa-trash-can' : (this.confirmType === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'));
            const isLogout = this.formAction.toLowerCase().includes('logout')
                || this.title.toLowerCase().includes('keluar')
                || this.icon === 'fa-arrow-right-from-bracket';
            this.badgeText = detail.badgeText || (isLogout ? 'KONFIRMASI KELUAR' : (this.confirmType === 'danger' ? 'KONFIRMASI HAPUS' : (this.confirmType === 'warning' ? 'PERINGATAN' : 'KONFIRMASI')));
            this.onConfirm = typeof detail.onConfirm === 'function' ? detail.onConfirm : (window.__confirmModalCallback || null);
            this.isSubmitting = false;
            this.open = true;
            document.documentElement.style.overflow = 'hidden';
            document.body.style.overflow = 'hidden';
        },

        closeModal() {
            if (!this.isSubmitting) {
                this.open = false;
                this.onConfirm = null;
                window.__confirmModalCallback = null;
                document.documentElement.style.overflow = '';
                document.body.style.overflow = '';
            }
        },

        submitAction() {
            if (typeof this.onConfirm === 'function') {
                const cb = this.onConfirm;
                this.closeModal();
                cb();
                return;
            }
            if (this.formAction) {
                this.isSubmitting = true;
                this.$refs.confirmForm.submit();
            }
        }
    }"
    @open-confirm-modal.window="initModal($event.detail)"
    @keydown.escape.window="closeModal()"
    x-cloak
>
    <!-- Deep Backdrop Blur Overlay -->
    <div 
        x-show="open" 
        x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="closeModal()"
        style="min-height: 100lvh;"
        class="fixed inset-0 w-full h-[100dvh] z-[999] bg-[#07101E]/75 backdrop-blur-md flex items-center justify-center p-4 sm:p-6 select-none overscroll-contain"
    >
        <!-- Modal Dialog Box -->
        <div 
            x-show="open" 
            x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-350"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            @click.stop
            class="relative w-full max-w-md rounded-[32px] bg-white/95 dark:bg-slate-900/95 border border-white/60 dark:border-slate-800 shadow-2xl p-6 sm:p-8 space-y-6 overflow-hidden"
        >
            <!-- Background Decorative Ambient Glow -->
            <div 
                class="absolute -top-20 -right-20 w-44 h-44 rounded-full pointer-events-none opacity-30 blur-3xl transition-colors duration-500"
                :class="{
                    'bg-rose-500': confirmType === 'danger',
                    'bg-amber-500': confirmType === 'warning',
                    'bg-emerald-500': confirmType === 'success',
                    'bg-blue-500': confirmType === 'primary'
                }"
            ></div>

            <div class="flex items-start gap-4 sm:gap-5 relative z-10">
                <!-- 3D Glowing Icon Pod -->
                <div 
                    class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center text-xl sm:text-2xl shrink-0 font-bold shadow-lg transition-colors duration-300"
                    :class="{
                        'bg-gradient-to-tr from-rose-600 to-red-500 text-white shadow-rose-500/30': confirmType === 'danger',
                        'bg-gradient-to-tr from-amber-600 to-orange-500 text-white shadow-amber-500/30': confirmType === 'warning',
                        'bg-gradient-to-tr from-emerald-600 to-teal-500 text-white shadow-emerald-500/30': confirmType === 'success',
                        'bg-gradient-to-tr from-blue-600 to-indigo-500 text-white shadow-blue-500/30': confirmType === 'primary'
                    }"
                >
                    <i class="fa-solid" :class="icon"></i>
                </div>

                <!-- Judul & Pesan -->
                <div class="space-y-1.5 min-w-0 flex-1 pt-0.5">
                    <div class="flex items-center gap-2 mb-1">
                        <span 
                            class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider border"
                            :class="{
                                'bg-rose-500/10 text-rose-700 border-rose-500/20': confirmType === 'danger',
                                'bg-amber-500/10 text-amber-700 border-amber-500/20': confirmType === 'warning',
                                'bg-emerald-500/10 text-emerald-700 border-emerald-500/20': confirmType === 'success',
                                'bg-blue-500/10 text-blue-700 border-blue-500/20': confirmType === 'primary'
                            }"
                            x-text="badgeText"
                        ></span>
                    </div>

                    <h3 class="text-base sm:text-lg font-black text-slate-900 dark:text-white tracking-tight leading-snug" x-text="title"></h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed font-normal break-words" x-text="message"></p>
                    
                    <template x-if="submessage">
                        <p class="text-[11px] sm:text-xs text-slate-400 font-medium pt-1 italic" x-text="submessage"></p>
                    </template>
                </div>
            </div>

            <!-- Form Eksekusi Tersembunyi -->
            <form x-ref="confirmForm" :action="formAction" method="POST" class="hidden">
                @csrf
                <template x-if="formMethod === 'DELETE'">
                    <input type="hidden" name="_method" value="DELETE">
                </template>
                <template x-if="formMethod === 'PUT'">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                <template x-if="formMethod === 'PATCH'">
                    <input type="hidden" name="_method" value="PATCH">
                </template>
            </form>

            <!-- Tombol Aksi Batal / Konfirmasi -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800 relative z-10">
                <button 
                    type="button" 
                    @click="closeModal()" 
                    :disabled="isSubmitting"
                    class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold text-xs transition-colors cursor-pointer disabled:opacity-50"
                >
                    Batal
                </button>
                

                <button 
                    type="button" 
                    @click="submitAction()" 
                    :disabled="isSubmitting"
                    class="px-6 py-2.5 rounded-xl text-white font-bold text-xs shadow-md transition-all flex items-center gap-2 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed hover:-translate-y-0.5 active:translate-y-0"
                    :class="{
                        'bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-700 hover:to-red-700 shadow-rose-600/25 hover:shadow-lg hover:shadow-rose-600/35': confirmType === 'danger',
                        'bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 shadow-amber-600/25 hover:shadow-lg hover:shadow-amber-600/35': confirmType === 'warning',
                        'bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 shadow-emerald-600/25 hover:shadow-lg hover:shadow-emerald-600/35': confirmType === 'success',
                        'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-blue-600/25 hover:shadow-lg hover:shadow-blue-600/35': confirmType === 'primary'
                    }"
                >
                    <template x-if="!isSubmitting">
                        <span x-text="confirmText"></span>
                    </template>
                    <template x-if="isSubmitting">
                        <span class="inline-flex items-center gap-2">
                            <i class="fa-solid fa-spinner animate-spin text-xs"></i>
                            <span>Memproses...</span>
                        </span>
                    </template>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    /**
     * Helper JavaScript Global untuk memunculkan Modal Konfirmasi dari tombol manapun
     */
    window.showConfirmModal = function(options) {
        options = options || {};
        window.__confirmModalCallback = typeof options.onConfirm === 'function' ? options.onConfirm : null;
        window.dispatchEvent(new CustomEvent('open-confirm-modal', {
            detail: options
        }));
    };
</script>
