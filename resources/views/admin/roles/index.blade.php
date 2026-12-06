@extends('layouts.admin')

@section('title', 'Admin & Hak Akses')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Dashboard')

@section('content')
<div class="space-y-8" x-data="{ createModal: false, activeTab: 'users' }">

    <!-- ============================================================ -->
    <!-- 1. BANNER ADMIN & HAK AKSES                                  -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-solid fa-user-shield text-xs"></i>
                    <span>KEAMANAN & KONTROL AKSES</span>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Admin & Hak Akses Sistem
                </h2>
                
                <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                    Pengelolaan identitas akun staf internal kecamatan, pengelompokan tingkatan peran (Roles), dan matriks pembatasan wewenang fitur portal.
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0">
                <div class="p-3.5 rounded-2xl bg-[#F8FAFD] border border-blue-100 flex items-center gap-2.5 text-xs font-bold text-slate-800">
                    <i class="fa-regular fa-calendar text-blue-600 text-sm"></i>
                    <span>28 Oktober 2026</span>
                </div>

                <button 
                    type="button" 
                    @click="createModal = true"
                    class="px-6 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all cursor-pointer"
                >
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Tambah Pengguna Admin</span>
                </button>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK AKSES                            -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total Administrator',
            'value' => '08',
            'subtitle' => 'Staf berwenang terdaftar',
            'icon' => 'fa-solid fa-user-shield',
            'color' => 'blue',
            'link' => route('admin.roles')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Tingkatan Peran',
            'value' => '04',
            'subtitle' => 'Super Admin, Verifikator, Loket, Humas',
            'icon' => 'fa-solid fa-id-card-clip',
            'color' => 'indigo',
            'link' => route('admin.roles')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Otentikasi 2FA',
            'value' => '100%',
            'subtitle' => 'Wajib bagi seluruh admin',
            'icon' => 'fa-solid fa-lock',
            'color' => 'emerald',
            'badge' => 'Aman',
            'link' => route('admin.roles')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Sesi Aktif Saat Ini',
            'value' => '05',
            'subtitle' => 'Sedang login & melayani',
            'icon' => 'fa-solid fa-desktop',
            'color' => 'cyan',
            'trend' => 'Aktif',
            'trendUp' => true,
            'link' => route('admin.roles')
        ])
    </div>

    <!-- ============================================================ -->
    <!-- 3. TABS: DAFTAR AKUN ADMIN VS MATRIKS HAK AKSES              -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs space-y-6" data-aos="fade-up">
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-4">
            <div class="flex gap-2 text-xs font-bold">
                <button 
                    type="button" 
                    @click="activeTab = 'users'" 
                    :class="activeTab === 'users' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-5 py-2.5 rounded-xl transition-all cursor-pointer flex items-center gap-2"
                >
                    <i class="fa-solid fa-users"></i>
                    <span>Daftar Akun Admin (8)</span>
                </button>
                <button 
                    type="button" 
                    @click="activeTab = 'matrix'" 
                    :class="activeTab === 'matrix' ? 'bg-blue-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-5 py-2.5 rounded-xl transition-all cursor-pointer flex items-center gap-2"
                >
                    <i class="fa-solid fa-table-list"></i>
                    <span>Matriks Hak Akses (RBAC)</span>
                </button>
            </div>

            <div x-show="activeTab === 'users'">
                <input 
                    type="text" 
                    placeholder="Cari admin, email, NIP..." 
                    class="px-4 py-2 rounded-xl bg-[#F8FAFD] border border-slate-200 text-xs text-slate-800 outline-none focus:border-blue-600"
                >
            </div>
        </div>

        <!-- Tab 1 Content: Daftar Akun Admin -->
        <div x-show="activeTab === 'users'" class="overflow-x-auto pt-2">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-[#0B1727] text-white uppercase tracking-wider font-bold text-[10px]">
                    <tr>
                        <th class="py-4 px-5 rounded-l-2xl">Nama Administrator & NIP</th>
                        <th class="py-4 px-5">Email & Kontak</th>
                        <th class="py-4 px-5">Peran / Wewenang</th>
                        <th class="py-4 px-5">Terakhir Aktif</th>
                        <th class="py-4 px-5">Status</th>
                        <th class="py-4 px-5 text-right rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    
                    <!-- Admin 1 -->
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-black text-xs flex items-center justify-center shrink-0">
                                    AD
                                </div>
                                <div>
                                    <div class="font-extrabold text-slate-900">Administrator Utama</div>
                                    <div class="text-[11px] font-mono text-slate-400">NIP. 19800101 200501 1 001</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-5">
                            <div class="font-medium text-slate-900">admin@mallusetasi.go.id</div>
                            <div class="text-[11px] text-slate-400">0812-3456-7890</div>
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                Super Administrator
                            </span>
                        </td>
                        <td class="py-4 px-5 font-medium text-slate-500 whitespace-nowrap">
                            Baru saja (Online)
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Aktif
                            </span>
                        </td>
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <button type="button" @click="alert('Edit Hak Akses')" class="font-bold text-blue-600 hover:text-blue-700 mr-3">Edit</button>
                            <button type="button" @click="alert('Kirim tautan reset password')" class="font-bold text-slate-500 hover:text-slate-700">Reset</button>
                        </td>
                    </tr>

                    <!-- Admin 2 -->
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white font-black text-xs flex items-center justify-center shrink-0">
                                    HS
                                </div>
                                <div>
                                    <div class="font-extrabold text-slate-900">H. Syamsir, S.Sos., M.Si.</div>
                                    <div class="text-[11px] font-mono text-slate-400">Camat Mallusetasi</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-5">
                            <div class="font-medium text-slate-900">camat@mallusetasi.go.id</div>
                            <div class="text-[11px] text-slate-400">0811-9876-5432</div>
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                Otorisator Tanda Tangan Elektronik (TTE)
                            </span>
                        </td>
                        <td class="py-4 px-5 font-medium text-slate-500 whitespace-nowrap">
                            15 menit yang lalu
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Aktif
                            </span>
                        </td>
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <button type="button" @click="alert('Edit Hak Akses')" class="font-bold text-blue-600 hover:text-blue-700 mr-3">Edit</button>
                            <button type="button" @click="alert('Kirim tautan reset password')" class="font-bold text-slate-500 hover:text-slate-700">Reset</button>
                        </td>
                    </tr>

                    <!-- Admin 3 -->
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-amber-600 text-white font-black text-xs flex items-center justify-center shrink-0">
                                    BS
                                </div>
                                <div>
                                    <div class="font-extrabold text-slate-900">Baharuddin Syam, S.Sos</div>
                                    <div class="text-[11px] font-mono text-slate-400">NIP. 19820320 200801 1 012</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-5">
                            <div class="font-medium text-slate-900">baharuddin@mallusetasi.go.id</div>
                            <div class="text-[11px] text-slate-400">0852-1122-3344</div>
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                Verifikator Berkas
                            </span>
                        </td>
                        <td class="py-4 px-5 font-medium text-slate-500 whitespace-nowrap">
                            30 menit yang lalu
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Aktif
                            </span>
                        </td>
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <button type="button" @click="alert('Edit Hak Akses')" class="font-bold text-blue-600 hover:text-blue-700 mr-3">Edit</button>
                            <button type="button" @click="alert('Kirim tautan reset password')" class="font-bold text-slate-500 hover:text-slate-700">Reset</button>
                        </td>
                    </tr>

                    <!-- Admin 4 -->
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-slate-600 text-white font-black text-xs flex items-center justify-center shrink-0">
                                    NR
                                </div>
                                <div>
                                    <div class="font-extrabold text-slate-900">Nur Rahmah, S.E.</div>
                                    <div class="text-[11px] font-mono text-slate-400">NIP. 19910815 201503 2 004</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-5">
                            <div class="font-medium text-slate-900">rahmah@mallusetasi.go.id</div>
                            <div class="text-[11px] text-slate-400">0821-4455-6677</div>
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                Petugas Loket
                            </span>
                        </td>
                        <td class="py-4 px-5 font-medium text-slate-500 whitespace-nowrap">
                            1 jam yang lalu
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Aktif
                            </span>
                        </td>
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <button type="button" @click="alert('Edit Hak Akses')" class="font-bold text-blue-600 hover:text-blue-700 mr-3">Edit</button>
                            <button type="button" @click="alert('Kirim tautan reset password')" class="font-bold text-slate-500 hover:text-slate-700">Reset</button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!-- Tab 2 Content: Matriks Hak Akses (RBAC) -->
        <div x-show="activeTab === 'matrix'" class="overflow-x-auto pt-2">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-[#0B1727] text-white uppercase tracking-wider font-bold text-[10px]">
                    <tr>
                        <th class="py-4 px-5 rounded-l-2xl">Fitur & Modul Layanan</th>
                        <th class="py-4 px-5 text-center">Super Admin</th>
                        <th class="py-4 px-5 text-center">Otorisator Tanda Tangan Elektronik (TTE)</th>
                        <th class="py-4 px-5 text-center">Verifikator Berkas</th>
                        <th class="py-4 px-5 text-center rounded-r-2xl">Petugas Loket</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-5 font-bold text-slate-900">Lihat & Periksa Berkas Permohonan</td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-5 font-bold text-slate-900">Ubah Status / Minta Perbaikan Berkas</td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-slate-300 font-bold"><i class="fa-solid fa-minus"></i></td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-5 font-bold text-slate-900">Otorisasi & Tanda Tangan Elektronik (TTE)</td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-slate-300 font-bold"><i class="fa-solid fa-minus"></i></td>
                        <td class="py-3.5 px-5 text-center text-slate-300 font-bold"><i class="fa-solid fa-minus"></i></td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-5 font-bold text-slate-900">Kelola & Tanggapi Pengaduan Masyarakat</td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-5 font-bold text-slate-900">Publikasi Berita & Konten Profil</td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-slate-300 font-bold"><i class="fa-solid fa-minus"></i></td>
                        <td class="py-3.5 px-5 text-center text-slate-300 font-bold"><i class="fa-solid fa-minus"></i></td>
                        <td class="py-3.5 px-5 text-center text-slate-300 font-bold"><i class="fa-solid fa-minus"></i></td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-5 font-bold text-slate-900">Konfigurasi Pengaturan Sistem & Gateway</td>
                        <td class="py-3.5 px-5 text-center text-emerald-600 font-black"><i class="fa-solid fa-check"></i></td>
                        <td class="py-3.5 px-5 text-center text-slate-300 font-bold"><i class="fa-solid fa-minus"></i></td>
                        <td class="py-3.5 px-5 text-center text-slate-300 font-bold"><i class="fa-solid fa-minus"></i></td>
                        <td class="py-3.5 px-5 text-center text-slate-300 font-bold"><i class="fa-solid fa-minus"></i></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

    <!-- Modal Tambah Admin Baru -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div @click.outside="createModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-lg w-full space-y-4" data-aos="zoom-in">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h4 class="text-base font-extrabold text-slate-900">Tambah Administrator Baru</h4>
                <button type="button" @click="createModal = false" class="text-slate-400 hover:text-slate-600 text-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form @submit.prevent="alert('Akun admin berhasil didaftarkan.'); createModal = false;" class="space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Lengkap & Gelar</label>
                    <input type="text" placeholder="Contoh: Muhammad Akbar, S.Kom." required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">NIP (18 Digit)</label>
                        <input 
                            type="number" 
                            inputmode="numeric"
                            maxlength="18"
                            minlength="18"
                            pattern="[0-9]{18}"
                            placeholder="18 digit NIP..." 
                            oninput="if(this.value.length > 18) this.value = this.value.slice(0, 18); this.value = this.value.replace(/[^0-9]/g, '');"
                            onkeydown="return !['e', 'E', '+', '-', '.'].includes(event.key)"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD] [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                        >
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Peran (Role)</label>
                        <select class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD] font-semibold text-slate-700">
                            <option>Verifikator Berkas</option>
                            <option>Petugas Loket</option>
                            <option>Operator Konten / Humas</option>
                            <option>Super Administrator</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Alamat Email Dinas</label>
                    <input type="email" placeholder="nama@mallusetasi.go.id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD]">
                </div>

                <div class="p-3.5 rounded-xl bg-blue-50/60 border border-blue-200 text-blue-800 text-[11px] leading-relaxed">
                    Tautan pembuatan kata sandi awal dan instruksi verifikasi 2FA akan dikirimkan otomatis ke alamat email yang didaftarkan.
                </div>

                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="flex-1 py-2.5 rounded-xl border text-xs font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700">Simpan & Undang</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

