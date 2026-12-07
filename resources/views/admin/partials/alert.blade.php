{{-- 
    Partial Alert Universal Modern & Elegan - Kecamatan Mallusetasi
    Dukungan:
    1. Otomatis via session flash: session('success'), session('error')/session('danger'), session('warning'), session('info')/session('status'), $errors->any()
    2. Manual dengan parameter: @include('admin.partials.alert', ['type' => 'success', 'title' => '...', 'message' => '...'])
--}}

@php
    $customType = $type ?? null;
    $customMessage = $message ?? null;
    $customTitle = $title ?? null;
    $isDismissible = $dismissible ?? true;
    $autoClose = $autoClose ?? 7000; // ms

    // Cegah duplikasi render alert flash session pada siklus request yang sama secara mutlak
    $hasRenderedFlash = request()->attributes->get('admin_flash_alert_rendered', false);
@endphp

{{-- ========================================================================= --}}
{{-- 1. ALERT DENGAN PROPS MANUAL --}}
{{-- ========================================================================= --}}
@if($customType && $customMessage)
    @php
        $typeConfigs = [
            'success' => [
                'tag' => 'BERHASIL',
                'title' => $customTitle ?? 'Tindakan Berhasil',
                'border' => 'border-emerald-500/25',
                'bg' => 'bg-white/95 dark:bg-slate-900/95',
                'accent' => 'from-emerald-500 to-teal-600',
                'icon_bg' => 'bg-emerald-500 text-white shadow-emerald-500/30',
                'icon' => 'fa-solid fa-circle-check',
                'text_title' => 'text-emerald-950 dark:text-emerald-200',
                'text_body' => 'text-emerald-800/90 dark:text-emerald-300/80',
                'badge' => 'bg-emerald-500/10 text-emerald-700 border-emerald-500/20',
                'bar' => 'bg-emerald-500',
            ],
            'error' => [
                'tag' => 'GAGAL',
                'title' => $customTitle ?? 'Terjadi Kesalahan',
                'border' => 'border-rose-500/25',
                'bg' => 'bg-white/95 dark:bg-slate-900/95',
                'accent' => 'from-rose-500 to-red-600',
                'icon_bg' => 'bg-rose-500 text-white shadow-rose-500/30',
                'icon' => 'fa-solid fa-circle-xmark',
                'text_title' => 'text-rose-950 dark:text-rose-200',
                'text_body' => 'text-rose-800/90 dark:text-rose-300/80',
                'badge' => 'bg-rose-500/10 text-rose-700 border-rose-500/20',
                'bar' => 'bg-rose-500',
            ],
            'danger' => [
                'tag' => 'GAGAL',
                'title' => $customTitle ?? 'Terjadi Kesalahan',
                'border' => 'border-rose-500/25',
                'bg' => 'bg-white/95 dark:bg-slate-900/95',
                'accent' => 'from-rose-500 to-red-600',
                'icon_bg' => 'bg-rose-500 text-white shadow-rose-500/30',
                'icon' => 'fa-solid fa-circle-xmark',
                'text_title' => 'text-rose-950 dark:text-rose-200',
                'text_body' => 'text-rose-800/90 dark:text-rose-300/80',
                'badge' => 'bg-rose-500/10 text-rose-700 border-rose-500/20',
                'bar' => 'bg-rose-500',
            ],
            'warning' => [
                'tag' => 'PERHATIAN',
                'title' => $customTitle ?? 'Peringatan Sistem',
                'border' => 'border-amber-500/25',
                'bg' => 'bg-white/95 dark:bg-slate-900/95',
                'accent' => 'from-amber-500 to-orange-600',
                'icon_bg' => 'bg-amber-500 text-white shadow-amber-500/30',
                'icon' => 'fa-solid fa-triangle-exclamation',
                'text_title' => 'text-amber-950 dark:text-amber-200',
                'text_body' => 'text-amber-800/90 dark:text-amber-300/80',
                'badge' => 'bg-amber-500/10 text-amber-700 border-amber-500/20',
                'bar' => 'bg-amber-500',
            ],
            'info' => [
                'tag' => 'INFORMASI',
                'title' => $customTitle ?? 'Pemberitahuan',
                'border' => 'border-blue-500/25',
                'bg' => 'bg-white/95 dark:bg-slate-900/95',
                'accent' => 'from-blue-600 to-indigo-600',
                'icon_bg' => 'bg-blue-600 text-white shadow-blue-500/30',
                'icon' => 'fa-solid fa-circle-info',
                'text_title' => 'text-slate-900 dark:text-blue-200',
                'text_body' => 'text-slate-600 dark:text-slate-300',
                'badge' => 'bg-blue-500/10 text-blue-700 border-blue-500/20',
                'bar' => 'bg-blue-600',
            ],
        ];
        $cfg = $typeConfigs[$customType] ?? $typeConfigs['info'];
    @endphp

    <div 
        x-data="{ show: true }"
        x-show="show"
        @if($autoClose)
            x-init="setTimeout(() => show = false, {{ $autoClose }})"
        @endif
        x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-400"
        x-transition:enter-start="opacity-0 -translate-y-3 scale-98"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-3 scale-98"
        class="relative mb-6 overflow-hidden rounded-2xl border {{ $cfg['border'] }} {{ $cfg['bg'] }} backdrop-blur-xl shadow-lg shadow-slate-900/5 transition-all"
        role="alert"
    >
        {{-- Garis Indikator Kiri Gradient --}}
        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b {{ $cfg['accent'] }}"></div>

        <div class="p-4 sm:p-5 flex items-start gap-3.5 sm:gap-4 pl-5">
            {{-- Icon Pod --}}
            <div class="w-10 h-10 rounded-xl {{ $cfg['icon_bg'] }} flex items-center justify-center shrink-0 shadow-md">
                <i class="{{ $cfg['icon'] }} text-base"></i>
            </div>

            <div class="flex-1 min-w-0 pr-2">
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider border {{ $cfg['badge'] }}">
                        {{ $cfg['tag'] }}
                    </span>
                    <h5 class="text-xs sm:text-sm font-black tracking-tight {{ $cfg['text_title'] }}">
                        {{ $cfg['title'] }}
                    </h5>
                </div>
                <p class="text-xs sm:text-[13px] leading-relaxed {{ $cfg['text_body'] }}">
                    {{ $customMessage }}
                </p>
            </div>

            @if($isDismissible)
                <button 
                    type="button" 
                    @click="show = false" 
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100/80 flex items-center justify-center transition-colors shrink-0 cursor-pointer"
                    aria-label="Tutup notifikasi"
                >
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            @endif
        </div>

        {{-- Animated Auto-dismiss Progress Bar --}}
        @if($autoClose)
            <div class="h-0.5 w-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                <div 
                    class="h-full {{ $cfg['bar'] }} transition-all duration-100 ease-linear"
                    :style="`width: ${progress}%`"
                ></div>
            </div>
        @endif
    </div>
@endif

@if(!$hasRenderedFlash && !$customType)
@php request()->attributes->set('admin_flash_alert_rendered', true); @endphp

{{-- ========================================================================= --}}
{{-- 2. ALERT SUKSES DARI SESSION FLASH --}}
{{-- ========================================================================= --}}
@if(session('success'))
    <div 
        x-data="{ show: true, progress: 100 }"
        x-show="show"
        x-init="
            const step = 100 / (7000 / 100);
            const timer = setInterval(() => {
                progress = Math.max(0, progress - step);
                if (progress <= 0) {
                    clearInterval(timer);
                    show = false;
                }
            }, 100);
        "
        x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-400"
        x-transition:enter-start="opacity-0 -translate-y-3 scale-98"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-3 scale-98"
        class="relative mb-6 overflow-hidden rounded-2xl border border-emerald-500/25 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl shadow-lg shadow-emerald-500/5 transition-all"
        role="alert"
    >
        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-emerald-500 to-teal-600"></div>

        <div class="p-4 sm:p-5 flex items-start gap-3.5 sm:gap-4 pl-5">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-emerald-500/30">
                <i class="fa-solid fa-circle-check text-base"></i>
            </div>

            <div class="flex-1 min-w-0 pr-2">
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-emerald-500/10 text-emerald-700 border border-emerald-500/20">
                        BERHASIL
                    </span>
                    <h5 class="text-xs sm:text-sm font-black tracking-tight text-emerald-950 dark:text-emerald-200">
                        Operasi Berhasil Dijalankan
                    </h5>
                </div>
                <p class="text-xs sm:text-[13px] leading-relaxed text-slate-700 dark:text-slate-300 font-medium">
                    {{ session('success') }}
                </p>
            </div>

            <button 
                type="button" 
                @click="show = false" 
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100/80 flex items-center justify-center transition-colors shrink-0 cursor-pointer"
                aria-label="Tutup notifikasi"
            >
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>

        <div class="h-0.5 w-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
            <div 
                class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 transition-all duration-100 ease-linear"
                :style="`width: ${progress}%`"
            ></div>
        </div>
    </div>
@endif

{{-- ========================================================================= --}}
{{-- 3. ALERT ERROR DARI SESSION FLASH --}}
{{-- ========================================================================= --}}
@if(session('error') || session('danger'))
    <div 
        x-data="{ show: true }" 
        x-show="show" 
        x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-400"
        x-transition:enter-start="opacity-0 -translate-y-3 scale-98"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-3 scale-98"
        class="relative mb-6 overflow-hidden rounded-2xl border border-rose-500/25 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl shadow-lg shadow-rose-500/5 transition-all"
        role="alert"
    >
        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-rose-500 to-red-600"></div>

        <div class="p-4 sm:p-5 flex items-start gap-3.5 sm:gap-4 pl-5">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-rose-600 to-red-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-rose-500/30">
                <i class="fa-solid fa-circle-exclamation text-base"></i>
            </div>

            <div class="flex-1 min-w-0 pr-2">
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-rose-500/10 text-rose-700 border border-rose-500/20">
                        GAGAL
                    </span>
                    <h5 class="text-xs sm:text-sm font-black tracking-tight text-rose-950 dark:text-rose-200">
                        Terjadi Kesalahan Sistem
                    </h5>
                </div>
                <p class="text-xs sm:text-[13px] leading-relaxed text-slate-700 dark:text-slate-300 font-medium">
                    {{ session('error') ?: session('danger') }}
                </p>
            </div>

            <button 
                type="button" 
                @click="show = false" 
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100/80 flex items-center justify-center transition-colors shrink-0 cursor-pointer"
                aria-label="Tutup notifikasi"
            >
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>
    </div>
@endif

{{-- ========================================================================= --}}
{{-- 4. ALERT PERINGATAN DARI SESSION FLASH --}}
{{-- ========================================================================= --}}
@if(session('warning'))
    <div 
        x-data="{ show: true }" 
        x-show="show" 
        x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-400"
        x-transition:enter-start="opacity-0 -translate-y-3 scale-98"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-3 scale-98"
        class="relative mb-6 overflow-hidden rounded-2xl border border-amber-500/25 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl shadow-lg shadow-amber-500/5 transition-all"
        role="alert"
    >
        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-amber-500 to-orange-600"></div>

        <div class="p-4 sm:p-5 flex items-start gap-3.5 sm:gap-4 pl-5">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-amber-500/30">
                <i class="fa-solid fa-triangle-exclamation text-base"></i>
            </div>

            <div class="flex-1 min-w-0 pr-2">
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-amber-500/10 text-amber-700 border border-amber-500/20">
                        PERINGATAN
                    </span>
                    <h5 class="text-xs sm:text-sm font-black tracking-tight text-amber-950 dark:text-amber-200">
                        Perlu Perhatian Anda
                    </h5>
                </div>
                <p class="text-xs sm:text-[13px] leading-relaxed text-slate-700 dark:text-slate-300 font-medium">
                    {{ session('warning') }}
                </p>
            </div>

            <button 
                type="button" 
                @click="show = false" 
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100/80 flex items-center justify-center transition-colors shrink-0 cursor-pointer"
                aria-label="Tutup notifikasi"
            >
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>
    </div>
@endif

{{-- ========================================================================= --}}
{{-- 5. ALERT INFORMASI / STATUS DARI SESSION FLASH --}}
{{-- ========================================================================= --}}
@if(session('info') || session('status'))
    <div 
        x-data="{ show: true }" 
        x-show="show" 
        x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-400"
        x-transition:enter-start="opacity-0 -translate-y-3 scale-98"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-3 scale-98"
        class="relative mb-6 overflow-hidden rounded-2xl border border-blue-500/25 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl shadow-lg shadow-blue-500/5 transition-all"
        role="alert"
    >
        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-blue-600 to-indigo-600"></div>

        <div class="p-4 sm:p-5 flex items-start gap-3.5 sm:gap-4 pl-5">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-blue-500/30">
                <i class="fa-solid fa-circle-info text-base"></i>
            </div>

            <div class="flex-1 min-w-0 pr-2">
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-blue-500/10 text-blue-700 border border-blue-500/20">
                        INFORMASI
                    </span>
                    <h5 class="text-xs sm:text-sm font-black tracking-tight text-slate-900 dark:text-blue-200">
                        Informasi Pembaruan
                    </h5>
                </div>
                <p class="text-xs sm:text-[13px] leading-relaxed text-slate-700 dark:text-slate-300 font-medium">
                    {{ session('info') ?: session('status') }}
                </p>
            </div>

            <button 
                type="button" 
                @click="show = false" 
                class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100/80 flex items-center justify-center transition-colors shrink-0 cursor-pointer"
                aria-label="Tutup notifikasi"
            >
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>
    </div>
@endif

{{-- ========================================================================= --}}
{{-- 6. ALERT VALIDASI FORM ERROR ($errors->any()) --}}
{{-- ========================================================================= --}}
@if($errors->any())
    <div 
        x-data="{ show: true }" 
        x-show="show" 
        x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-400"
        x-transition:enter-start="opacity-0 -translate-y-3 scale-98"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-3 scale-98"
        class="relative mb-6 overflow-hidden rounded-2xl border border-rose-500/30 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl shadow-lg shadow-rose-500/5 transition-all"
        role="alert"
    >
        <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-rose-500 to-red-600"></div>

        <div class="p-4 sm:p-5 pl-5">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-rose-600 to-red-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-rose-500/30">
                        <i class="fa-solid fa-shield-halved text-base"></i>
                    </div>

                    <div>
                        <div class="flex items-center gap-2 mb-1 flex-wrap">
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-rose-500/10 text-rose-700 border border-rose-500/20">
                                VALIDASI FORMULIR
                            </span>
                            <h5 class="text-xs sm:text-sm font-black tracking-tight text-rose-950 dark:text-rose-200">
                                Terdapat {{ $errors->count() }} kolom yang perlu diperbaiki:
                            </h5>
                        </div>
                        <p class="text-[11px] sm:text-xs text-slate-500 mb-3">
                            Mohon periksa data formulir sebelum menyimpan kembali ke dalam sistem.
                        </p>
                    </div>
                </div>

                <button 
                    type="button" 
                    @click="show = false" 
                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100/80 flex items-center justify-center transition-colors shrink-0 cursor-pointer"
                    aria-label="Tutup notifikasi"
                >
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>

            <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2 pl-13">
                @foreach($errors->all() as $error)
                    <div class="flex items-center gap-2 p-2 rounded-xl bg-rose-50/60 dark:bg-rose-950/20 border border-rose-100 dark:border-rose-900/30 text-rose-800 dark:text-rose-300 text-xs font-semibold">
                        <i class="fa-solid fa-circle-exclamation text-[11px] text-rose-500 shrink-0"></i>
                        <span class="break-words">{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
@endif
