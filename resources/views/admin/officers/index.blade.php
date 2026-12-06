@extends('layouts.admin')

@section('title', 'Petugas & Penugasan')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Dashboard')

@section('content')
<div class="space-y-8" x-data="{ assignModal: false, filterStatus: 'all' }">

    <!-- ============================================================ -->
    <!-- 1. BANNER PETUGAS & PENUGASAN LOKET                          -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-solid fa-briefcase text-xs"></i>
                    <span>MANAJEMEN PENUGASAN PETUGAS</span>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Petugas & Penugasan Loket
                </h2>
                
                <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                    Pengaturan jadwal giliran kerja loket pelayanan paten, verifikator berkas online, dan petugas tindak lanjut aspirasi pengaduan warga.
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
                    @click="assignModal = true"
                    class="px-6 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 flex items-center gap-2 transition-all cursor-pointer"
                >
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Atur Penugasan Staf</span>
                </button>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK PETUGAS                          -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total Petugas',
            'value' => '12',
            'subtitle' => 'Staf pelayanan kecamatan',
            'icon' => 'fa-solid fa-user-group',
            'color' => 'blue',
            'link' => route('admin.officers')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Loket On-Duty',
            'value' => '04',
            'subtitle' => 'Shift pagi aktif',
            'icon' => 'fa-solid fa-headset',
            'color' => 'indigo',
            'badge' => 'Bertugas',
            'link' => route('admin.officers')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Verifikator Berkas',
            'value' => '03',
            'subtitle' => 'Pemeriksa dokumen digital',
            'icon' => 'fa-solid fa-file-circle-check',
            'color' => 'amber',
            'link' => route('admin.officers')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Pejabat Tanda Tangan Elektronik (TTE)',
            'value' => '02',
            'subtitle' => 'Camat & Sekcam Mallusetasi',
            'icon' => 'fa-solid fa-signature',
            'color' => 'emerald',
            'badge' => 'Otorisator',
            'link' => route('admin.officers')
        ])
    </div>

    <!-- ============================================================ -->
    <!-- 3. GRID KARTU DAFTAR PETUGAS & PENUGASAN                     -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs space-y-6" data-aos="fade-up">
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Daftar Penugasan & Shift Pelayanan
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    Pantau status kehadiran dan alokasi antrean berkas masing-masing petugas.
                </p>
            </div>

            <!-- Tab Filter Status -->
            <div class="flex flex-wrap gap-2 text-xs font-bold">
                <button 
                    type="button" 
                    @click="filterStatus = 'all'" 
                    :class="filterStatus === 'all' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-4 py-2 rounded-xl transition-colors cursor-pointer"
                >Semua (6)</button>
                <button 
                    type="button" 
                    @click="filterStatus = 'duty'" 
                    :class="filterStatus === 'duty' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-4 py-2 rounded-xl transition-colors cursor-pointer"
                >Bertugas (4)</button>
                <button 
                    type="button" 
                    @click="filterStatus = 'rest'" 
                    :class="filterStatus === 'rest' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    class="px-4 py-2 rounded-xl transition-colors cursor-pointer"
                >Istirahat (2)</button>
            </div>
        </div>

        <!-- Grid Cards Petugas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pt-2">
            
            <!-- Card 1 -->
            <div class="p-6 rounded-3xl border border-slate-200 bg-[#F8FAFD] space-y-4 hover:border-blue-300 transition-all">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white font-black text-sm flex items-center justify-center shadow-md shadow-blue-600/30">
                            AH
                        </div>
                        <div>
                            <div class="text-sm font-black text-slate-900">Ahmad Hidayat, S.STP</div>
                            <div class="text-[11px] font-mono text-slate-500">NIP. 19850412 201001 1 008</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Bertugas
                    </span>
                </div>

                <div class="pt-2 border-t border-slate-200/60 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Penugasan:</span>
                        <strong class="text-slate-900">Loket 1 - Persuratan</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Antrean Ditangani:</span>
                        <strong class="text-blue-600">14 Pengajuan Hari Ini</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Jam Kerja:</span>
                        <span class="text-slate-800">08.00 - 15.30 WITA</span>
                    </div>
                </div>

                <div class="pt-2 flex gap-2">
                    <button type="button" @click="alert('Alihkan tugas')" class="flex-1 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50">Alihkan</button>
                    <button type="button" @click="alert('Detail kinerja Ahmad Hidayat')" class="flex-1 py-2 rounded-xl bg-blue-600 text-xs font-bold text-white hover:bg-blue-700">Detail</button>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="p-6 rounded-3xl border border-slate-200 bg-[#F8FAFD] space-y-4 hover:border-blue-300 transition-all">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white font-black text-sm flex items-center justify-center shadow-md shadow-indigo-600/30">
                            NR
                        </div>
                        <div>
                            <div class="text-sm font-black text-slate-900">Nur Rahmah, S.E.</div>
                            <div class="text-[11px] font-mono text-slate-500">NIP. 19910815 201503 2 004</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Bertugas
                    </span>
                </div>

                <div class="pt-2 border-t border-slate-200/60 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Penugasan:</span>
                        <strong class="text-slate-900">Loket 2 - Izin Fasilitas Umum</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Antrean Ditangani:</span>
                        <strong class="text-blue-600">9 Berkas Fasilitas</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Jam Kerja:</span>
                        <span class="text-slate-800">08.00 - 15.30 WITA</span>
                    </div>
                </div>

                <div class="pt-2 flex gap-2">
                    <button type="button" @click="alert('Alihkan tugas')" class="flex-1 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50">Alihkan</button>
                    <button type="button" @click="alert('Detail kinerja Nur Rahmah')" class="flex-1 py-2 rounded-xl bg-blue-600 text-xs font-bold text-white hover:bg-blue-700">Detail</button>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="p-6 rounded-3xl border border-slate-200 bg-[#F8FAFD] space-y-4 hover:border-blue-300 transition-all">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-amber-600 text-white font-black text-sm flex items-center justify-center shadow-md shadow-amber-600/30">
                            BS
                        </div>
                        <div>
                            <div class="text-sm font-black text-slate-900">Baharuddin Syam, S.Sos</div>
                            <div class="text-[11px] font-mono text-slate-500">NIP. 19820320 200801 1 012</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        Istirahat
                    </span>
                </div>

                <div class="pt-2 border-t border-slate-200/60 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Penugasan:</span>
                        <strong class="text-slate-900">Verifikator Dokumen Tanda Tangan Elektronik (TTE)</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Antrean Selesai:</span>
                        <strong class="text-emerald-600">22 Berkas Lolos</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Kembali Bertugas:</span>
                        <span class="text-amber-700 font-bold">13.00 WITA</span>
                    </div>
                </div>

                <div class="pt-2 flex gap-2">
                    <button type="button" @click="alert('Panggil bertugas')" class="flex-1 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50">Panggil</button>
                    <button type="button" @click="alert('Detail kinerja Baharuddin')" class="flex-1 py-2 rounded-xl bg-blue-600 text-xs font-bold text-white hover:bg-blue-700">Detail</button>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="p-6 rounded-3xl border border-slate-200 bg-[#F8FAFD] space-y-4 hover:border-blue-300 transition-all">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-rose-600 text-white font-black text-sm flex items-center justify-center shadow-md shadow-rose-600/30">
                            FD
                        </div>
                        <div>
                            <div class="text-sm font-black text-slate-900">Fadilah Dania, A.Md.</div>
                            <div class="text-[11px] font-mono text-slate-500">NIP. 19951102 201903 2 009</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Bertugas
                    </span>
                </div>

                <div class="pt-2 border-t border-slate-200/60 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Penugasan:</span>
                        <strong class="text-slate-900">Loket Pengaduan & Aspirasi</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Pengaduan Masuk:</span>
                        <strong class="text-rose-600">3 Laporan Hari Ini</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Jam Kerja:</span>
                        <span class="text-slate-800">08.00 - 15.30 WITA</span>
                    </div>
                </div>

                <div class="pt-2 flex gap-2">
                    <button type="button" @click="alert('Alihkan tugas')" class="flex-1 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50">Alihkan</button>
                    <button type="button" @click="alert('Detail kinerja Fadilah')" class="flex-1 py-2 rounded-xl bg-blue-600 text-xs font-bold text-white hover:bg-blue-700">Detail</button>
                </div>
            </div>

            <!-- Card 5 (Pejabat TTE) -->
            <div class="p-6 rounded-3xl border border-blue-200 bg-blue-50/30 space-y-4 hover:border-blue-400 transition-all">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-[#0B1727] text-white font-black text-sm flex items-center justify-center shadow-md shadow-slate-900/30">
                            HS
                        </div>
                        <div>
                            <div class="text-sm font-black text-slate-900">H. Syamsir, S.Sos., M.Si.</div>
                            <div class="text-[11px] font-mono text-slate-500">Camat Mallusetasi</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                        Pejabat Tanda Tangan Elektronik (TTE)
                    </span>
                </div>

                <div class="pt-2 border-t border-slate-200/60 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Otoritas:</span>
                        <strong class="text-slate-900">Penandatangan Utama Tanda Tangan Elektronik (TTE)</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Sertifikat Digital:</span>
                        <strong class="text-emerald-700">Tanda Tangan Elektronik (TTE) Aktif (Valid)</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Surat Ditandatangani:</span>
                        <span class="text-blue-700 font-bold">1.146 Dokumen</span>
                    </div>
                </div>

                <div class="pt-2 flex gap-2">
                    <button type="button" @click="alert('Lihat log Tanda Tangan Elektronik (TTE) Camat')" class="w-full py-2 rounded-xl bg-slate-900 text-xs font-bold text-white hover:bg-slate-800">Log Otorisasi Tanda Tangan Elektronik (TTE)</button>
                </div>
            </div>

            <!-- Card 6 (Sekcam) -->
            <div class="p-6 rounded-3xl border border-blue-200 bg-blue-50/30 space-y-4 hover:border-blue-400 transition-all">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-[#0B1727] text-white font-black text-sm flex items-center justify-center shadow-md shadow-slate-900/30">
                            MW
                        </div>
                        <div>
                            <div class="text-sm font-black text-slate-900">Muh. Wahyudi, S.STP</div>
                            <div class="text-[11px] font-mono text-slate-500">Sekretaris Camat</div>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                        Pejabat Tanda Tangan Elektronik (TTE)
                    </span>
                </div>

                <div class="pt-2 border-t border-slate-200/60 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Otoritas:</span>
                        <strong class="text-slate-900">Wakil Penandatangan (Plh)</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Sertifikat Digital:</span>
                        <strong class="text-emerald-700">Tanda Tangan Elektronik (TTE) Aktif (Valid)</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Surat Ditandatangani:</span>
                        <span class="text-blue-700 font-bold">102 Dokumen</span>
                    </div>
                </div>

                <div class="pt-2 flex gap-2">
                    <button type="button" @click="alert('Lihat log Tanda Tangan Elektronik (TTE) Sekcam')" class="w-full py-2 rounded-xl bg-slate-900 text-xs font-bold text-white hover:bg-slate-800">Log Otorisasi Tanda Tangan Elektronik (TTE)</button>
                </div>
            </div>

        </div>

    </div>

    <!-- Modal Atur Penugasan Staf -->
    <div x-show="assignModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div @click.outside="assignModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-lg w-full space-y-4" data-aos="zoom-in">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h4 class="text-base font-extrabold text-slate-900">Atur Penugasan & Shift Staf</h4>
                <button type="button" @click="assignModal = false" class="text-slate-400 hover:text-slate-600 text-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form @submit.prevent="alert('Penugasan staf berhasil diperbarui.'); assignModal = false;" class="space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Pilih Pegawai / Staf</label>
                    <select class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD] font-semibold text-slate-700">
                        <option>Ahmad Hidayat, S.STP (Loket 1)</option>
                        <option>Nur Rahmah, S.E. (Loket 2)</option>
                        <option>Baharuddin Syam, S.Sos (Verifikator)</option>
                        <option>Fadilah Dania, A.Md. (Pengaduan)</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Posisi Loket</label>
                        <select class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD]">
                            <option>Loket 1 - Persuratan</option>
                            <option>Loket 2 - Perizinan Usaha</option>
                            <option>Loket 3 - Kependudukan</option>
                            <option>Verifikator Berkas Online</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Shift Kerja</label>
                        <select class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD]">
                            <option>Pagi (08.00 - 12.00)</option>
                            <option>Siang (12.00 - 15.30)</option>
                            <option>Full Shift (08.00 - 15.30)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Catatan Instruksi</label>
                    <textarea rows="2" placeholder="Instruksi khusus prioritas antrean..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD]"></textarea>
                </div>

                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="assignModal = false" class="flex-1 py-2.5 rounded-xl border text-xs font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700">Simpan Penugasan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

