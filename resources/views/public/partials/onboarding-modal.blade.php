{{-- First-Time User Onboarding Modal with Reading Checklist --}}
<div
    id="firstTimeOnboardingModal"
    style="min-height: 100lvh; z-index: 100030;"
    class="hidden fixed inset-0 w-full h-[100dvh] z-[100030] bg-[#030D1B]/80 backdrop-blur-md flex items-center justify-center p-3 sm:p-6 overscroll-contain"
    role="dialog"
    aria-modal="true"
    aria-labelledby="onboardingModalTitle"
>
    <div class="relative w-full max-w-2xl rounded-3xl bg-white border border-slate-200/90 shadow-2xl overflow-hidden flex flex-col max-h-[90dvh]">
        {{-- Header Navy --}}
        <div class="bg-gradient-to-r from-[#030D1B] via-[#0B2247] to-[#071D3E] px-5 py-5 sm:px-7 sm:py-6 text-white shrink-0">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/logo-barru.png') }}" alt="Kabupaten Barru" class="h-7 sm:h-8 w-auto object-contain">
                </div>
                <div class="min-w-0">
                    <div class="text-[10px] sm:text-[11px] font-extrabold text-sky-300 uppercase tracking-widest">
                        PANDUAN PENGGUNA BARU
                    </div>
                    <h2 id="onboardingModalTitle" class="text-base sm:text-xl font-black tracking-tight leading-snug">
                        Selamat Datang di Portal Kecamatan Mallusetasi
                    </h2>
                </div>
            </div>
        </div>

        {{-- Konten Tutorial (Scrollable) --}}
        <div class="p-5 sm:p-7 space-y-4 overflow-y-auto flex-1 text-slate-700">
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Sebelum mulai menggunakan layanan digital Kecamatan Mallusetasi, silakan baca panduan singkat alur penggunaan website berikut ini:
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="p-3.5 sm:p-4 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-blue-600 text-white text-xs font-black flex items-center justify-center shrink-0">1</span>
                        <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Daftar &amp; Lengkapi Profil</h3>
                    </div>
                    <p class="text-[11px] sm:text-xs text-slate-600 leading-relaxed">
                        Masuk atau daftar akun warga, lalu lengkapi NIK, domisili, foto KTP, dan nomor WhatsApp aktif di menu <strong>Profil Pribadi</strong> agar akun dapat divalidasi admin.
                    </p>
                </div>

                <div class="p-3.5 sm:p-4 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-emerald-600 text-white text-xs font-black flex items-center justify-center shrink-0">2</span>
                        <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Ajukan Surat Online</h3>
                    </div>
                    <p class="text-[11px] sm:text-xs text-slate-600 leading-relaxed">
                        Buka menu <strong>Surat</strong>, pilih layanan (Rekomendasi Nikah / Izin Fasilitas Umum), isi formulir, dan pantau progresnya menggunakan <strong>Kode Tracking</strong>.
                    </p>
                </div>

                <div class="p-3.5 sm:p-4 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-amber-600 text-white text-xs font-black flex items-center justify-center shrink-0">3</span>
                        <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Sampaikan Pengaduan</h3>
                    </div>
                    <p class="text-[11px] sm:text-xs text-slate-600 leading-relaxed">
                        Kirim laporan atau aspirasi warga melalui menu <strong>Pengaduan</strong> beserta foto bukti, lalu lacak tindak lanjutnya melalui <strong>Nomor Tiket</strong> atau menu <strong>Riwayat</strong>.
                    </p>
                </div>

                <div class="p-3.5 sm:p-4 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-indigo-600 text-white text-xs font-black flex items-center justify-center shrink-0">4</span>
                        <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Notifikasi &amp; Keamanan</h3>
                    </div>
                    <p class="text-[11px] sm:text-xs text-slate-600 leading-relaxed">
                        Aktifkan notifikasi sistem dan WhatsApp di menu <strong>Notifikasi</strong> serta keamanan 2FA di <strong>Privasi &amp; Keamanan</strong> untuk menerima pembaruan status secara langsung.
                    </p>
                </div>
            </div>
        </div>

        {{-- Footer: Reading Checklist & Tombol Mulai --}}
        <div class="px-5 py-4 sm:px-7 sm:py-5 bg-slate-50 border-t border-slate-200/80 space-y-4 shrink-0">
            <label for="onboardingReadCheckbox" class="flex items-start gap-3 cursor-pointer select-none group">
                <input
                    type="checkbox"
                    id="onboardingReadCheckbox"
                    class="mt-0.5 w-4 h-4 sm:w-5 sm:h-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer shrink-0"
                >
                <span class="text-xs sm:text-sm font-semibold text-slate-800 group-hover:text-blue-700 transition-colors leading-snug">
                    Saya telah membaca dan memahami panduan penggunaan website Portal Kecamatan Mallusetasi.
                </span>
            </label>

            <button
                type="button"
                id="onboardingStartBtn"
                disabled
                class="w-full py-3 sm:py-3.5 px-6 rounded-xl font-bold text-xs sm:text-sm transition-all flex items-center justify-center gap-2 bg-slate-200 text-slate-400 cursor-not-allowed"
            >
                <span>Mulai Menggunakan Website</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const STORAGE_KEY = 'mallusetasi_onboarding_done_v1';
    const modal = document.getElementById('firstTimeOnboardingModal');
    const checkbox = document.getElementById('onboardingReadCheckbox');
    const startBtn = document.getElementById('onboardingStartBtn');
    if (!modal || !checkbox || !startBtn) return;

    let alreadyDone = false;
    try {
        alreadyDone = localStorage.getItem(STORAGE_KEY) === '1';
    } catch (e) {}
    if (!alreadyDone && document.cookie.includes(STORAGE_KEY + '=1')) {
        alreadyDone = true;
    }

    if (alreadyDone) {
        return;
    }

    // Tampilkan panduan pada kunjungan pertama dan kunci scroll halaman
    modal.classList.remove('hidden');
    document.documentElement.style.overflow = 'hidden';
    document.body.style.overflow = 'hidden';

    const syncButtonState = () => {
        const checked = checkbox.checked;
        startBtn.disabled = !checked;
        if (checked) {
            startBtn.classList.remove('bg-slate-200', 'text-slate-400', 'cursor-not-allowed');
            startBtn.classList.add('bg-blue-600', 'hover:bg-blue-700', 'text-white', 'shadow-lg', 'shadow-blue-600/25', 'cursor-pointer');
        } else {
            startBtn.classList.add('bg-slate-200', 'text-slate-400', 'cursor-not-allowed');
            startBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700', 'text-white', 'shadow-lg', 'shadow-blue-600/25', 'cursor-pointer');
        }
    };

    checkbox.addEventListener('change', syncButtonState);

    startBtn.addEventListener('click', function () {
        if (!checkbox.checked) return;
        try {
            localStorage.setItem(STORAGE_KEY, '1');
        } catch (e) {}
        document.cookie = STORAGE_KEY + '=1; max-age=31536000; path=/; SameSite=Lax';

        modal.classList.add('hidden');
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
        window.dispatchEvent(new CustomEvent('mallusetasi:onboarding-completed'));
    });
});
</script>
