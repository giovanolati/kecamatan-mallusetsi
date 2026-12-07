{{-- Sidebar Menu Pengaturan Akun Sesuai Mockup 1:1 --}}
<div class="space-y-6" data-aos="fade-right" data-aos-duration="700">
    {{-- Menu List Card --}}
    <div class="bg-white border border-slate-200/80 rounded-3xl p-4 shadow-xs">
        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-3 pt-2 pb-3">
            MENU PENGATURAN
        </div>

        <nav class="space-y-1">
            @php
                $isGoogleLogin = (bool) session('logged_in_with_google', !empty(auth()->user()?->google_id));
                $menuItems = array_values(array_filter([
                    ['route' => 'account.profile', 'label' => 'Profil Pribadi'],
                    $isGoogleLogin ? null : ['route' => 'account.password', 'label' => 'Ubah Kata Sandi'],
                    ['route' => 'account.notifications', 'label' => 'Notifikasi'],
                    ['route' => 'account.privacy', 'label' => 'Privasi & Keamanan'],
                    ['route' => 'account.activity', 'label' => 'Riwayat Aktivitas'],
                    ['route' => 'account.history', 'label' => 'Riwayat'],
                ]));
            @endphp

            @foreach ($menuItems as $item)
                @php
                    $isActive = request()->routeIs($item['route']);
                @endphp
                <a 
                    href="{{ route($item['route']) }}"
                    class="block px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-150
                        {{ $isActive 
                            ? 'bg-[#EEF4FB] text-blue-600 font-bold' 
                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <div class="pt-2 mt-2 border-t border-slate-100">
                <button 
                    type="button"
                    @click="showConfirmModal({
                        title: 'Konfirmasi Keluar Akun',
                        message: 'Apakah Anda yakin ingin keluar dari akun warga Anda di Portal Kecamatan Mallusetasi?',
                        confirmText: 'Ya, Keluar',
                        confirmType: 'danger',
                        icon: 'fa-arrow-right-from-bracket',
                        formAction: '{{ route('logout') }}',
                        formMethod: 'POST'
                    })"
                    class="w-full flex items-center gap-2.5 px-4 py-3 rounded-xl text-xs sm:text-sm font-bold text-rose-600 hover:bg-rose-50 transition-all text-left cursor-pointer"
                >
                    <i class="fa-solid fa-arrow-right-from-bracket text-xs text-rose-500"></i>
                    <span>Keluar dari Akun</span>
                </button>
            </div>
        </nav>
    </div>

    {{-- Card "Butuh bantuan?" Sesuai Mockup --}}
    <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-xs space-y-3">
        <h4 class="text-slate-900 font-extrabold text-sm sm:text-base">
            Butuh bantuan?
        </h4>
        <p class="text-slate-500 text-xs leading-relaxed">
            Hubungi petugas kecamatan apabila mengalami kendala saat memperbarui informasi akun.
        </p>
        <div class="pt-2">
            <a 
                href="{{ route('home') }}#kontak" 
                class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition-all"
            >
                Pusat Bantuan
            </a>
        </div>
    </div>
</div>
