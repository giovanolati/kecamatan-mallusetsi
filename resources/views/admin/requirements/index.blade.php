@extends('layouts.admin')

@section('title', 'Jenis & Persyaratan Layanan')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Dashboard')

@section('content')
<div class="space-y-8" x-data="{ createModal: false }">

    <!-- ============================================================ -->
    <!-- 1. BANNER JENIS & PERSYARATAN                                -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs relative overflow-hidden" data-aos="fade-down" data-aos-duration="700">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EEF4FB] text-blue-600 font-extrabold text-xs">
                    <i class="fa-solid fa-file-contract text-xs"></i>
                    <span>STANDAR PELAYANAN OPERASIONAL</span>
                </div>
                
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                    Jenis & Persyaratan Layanan
                </h2>
                
                <p class="text-slate-500 text-sm max-w-2xl font-normal leading-relaxed">
                    Kelola standar operasional prosedur, dokumen persyaratan wajib, dan estimasi waktu penyelesaian (SLA) untuk seluruh layanan administrasi Kecamatan Mallusetasi.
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
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Jenis Layanan</span>
                </button>
            </div>

        </div>
    </div>

    <!-- ============================================================ -->
    <!-- 2. 4 KARTU METRIK STATISTIK                                  -->
    <!-- ============================================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5" data-aos="fade-up">
        @include('admin.partials.stat-card', [
            'title' => 'Total Jenis Surat',
            'value' => '2',
            'subtitle' => 'Layanan administrasi online',
            'icon' => 'fa-solid fa-file-lines',
            'color' => 'blue',
            'link' => route('admin.requirements')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Standar SLA Rata-rata',
            'value' => '24 Jam',
            'subtitle' => 'Maksimal 2 hari kerja',
            'icon' => 'fa-regular fa-clock',
            'color' => 'indigo',
            'badge' => 'Cepat',
            'link' => route('admin.requirements')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Dokumen Persyaratan',
            'value' => '28',
            'subtitle' => 'Format berkas digital JPG/PDF',
            'icon' => 'fa-solid fa-folder-open',
            'color' => 'amber',
            'link' => route('admin.requirements')
        ])

        @include('admin.partials.stat-card', [
            'title' => 'Tarif Pelayanan',
            'value' => 'Rp 0',
            'subtitle' => '100% Bebas Biaya (Gratis)',
            'icon' => 'fa-solid fa-hand-holding-dollar',
            'color' => 'emerald',
            'badge' => 'Gratis',
            'link' => route('admin.requirements')
        ])
    </div>

    <!-- ============================================================ -->
    <!-- 3. TABEL DAFTAR JENIS SURAT & PERSYARATAN                    -->
    <!-- ============================================================ -->
    <div class="bg-white border border-slate-200/80 rounded-[32px] p-6 sm:p-10 shadow-xs space-y-6" data-aos="fade-up">
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Daftar Master Layanan & Persyaratan Berkas
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    Konfigurasi berkas yang wajib diunggah pemohon sebelum surat dapat diproses petugas.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <input 
                    type="text" 
                    placeholder="Cari jenis surat atau kode..." 
                    class="px-4 py-2.5 rounded-2xl bg-[#F8FAFD] border border-slate-200/80 text-xs text-slate-800 outline-none focus:border-blue-600"
                >
            </div>
        </div>

        <!-- Tabel Standar Layanan -->
        <div class="overflow-x-auto pt-2">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-[#0B1727] text-white uppercase tracking-wider font-bold text-[10px]">
                    <tr>
                        <th class="py-4 px-5 rounded-l-2xl">Kode & Layanan</th>
                        <th class="py-4 px-5">Kategori</th>
                        <th class="py-4 px-5">Dokumen Persyaratan Wajib</th>
                        <th class="py-4 px-5">Estimasi SLA</th>
                        <th class="py-4 px-5">Format Surat</th>
                        <th class="py-4 px-5">Status</th>
                        <th class="py-4 px-5 text-right rounded-r-2xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    
                    <!-- Row 1: Surat Rekomendasi Nikah -->
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-5">
                            <div class="font-extrabold text-slate-900 text-sm">Surat Rekomendasi Nikah</div>
                            <div class="text-[11px] font-mono text-blue-600 mt-0.5">SRN-01</div>
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                Pernikahan
                            </span>
                        </td>
                        <td class="py-4 px-5">
                            <div class="flex flex-wrap gap-1 max-w-xs">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-medium">Scan KTP Calon & Pasangan</span>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-medium">Scan KK Asal</span>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-medium">Pengantar Desa/Kelurahan</span>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-medium">Pas Foto 3x4</span>
                            </div>
                        </td>
                        <td class="py-4 px-5 font-bold text-slate-900">
                            1 Hari Kerja
                        </td>
                        <td class="py-4 px-5">
                            <span class="inline-flex items-center gap-1 font-semibold text-emerald-700 text-[11px]">
                                <i class="fa-solid fa-qrcode text-xs"></i>
                                <span>PDF Tanda Tangan Elektronik (TTE) Elektronik</span>
                            </span>
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Aktif
                            </span>
                        </td>
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <button type="button" @click="alert('Edit persyaratan Surat Rekomendasi Nikah')" class="font-bold text-blue-600 hover:text-blue-700 mr-3">Edit</button>
                            <button type="button" @click="alert('Detail SOP')" class="font-bold text-slate-500 hover:text-slate-700">Detail</button>
                        </td>
                    </tr>

                    <!-- Row 2: Surat Izin Fasilitas Umum -->
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-5">
                            <div class="font-extrabold text-slate-900 text-sm">Surat Izin Pemakaian Fasilitas Umum</div>
                            <div class="text-[11px] font-mono text-blue-600 mt-0.5">SIF-02</div>
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                Fasilitas Publik
                            </span>
                        </td>
                        <td class="py-4 px-5">
                            <div class="flex flex-wrap gap-1 max-w-xs">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-medium">Scan KTP Pemohon</span>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-medium">Surat Permohonan / Proposal</span>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-medium">Rincian Jadwal & Waktu</span>
                            </div>
                        </td>
                        <td class="py-4 px-5 font-bold text-slate-900">
                            1 Hari Kerja
                        </td>
                        <td class="py-4 px-5">
                            <span class="inline-flex items-center gap-1 font-semibold text-emerald-700 text-[11px]">
                                <i class="fa-solid fa-qrcode text-xs"></i>
                                <span>PDF Tanda Tangan Elektronik (TTE) Elektronik</span>
                            </span>
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Aktif
                            </span>
                        </td>
                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <button type="button" @click="alert('Edit persyaratan Surat Izin Fasilitas Umum')" class="font-bold text-blue-600 hover:text-blue-700 mr-3">Edit</button>
                            <button type="button" @click="alert('Detail SOP')" class="font-bold text-slate-500 hover:text-slate-700">Detail</button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

    </div>

    <!-- Modal Tambah Layanan Baru -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div @click.outside="createModal = false" class="bg-white rounded-[28px] border border-slate-200 shadow-2xl p-6 sm:p-8 max-w-lg w-full space-y-4" data-aos="zoom-in">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h4 class="text-base font-extrabold text-slate-900">Tambah Jenis Layanan Baru</h4>
                <button type="button" @click="createModal = false" class="text-slate-400 hover:text-slate-600 text-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form @submit.prevent="alert('Jenis layanan berhasil ditambahkan.'); createModal = false;" class="space-y-4 text-xs">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kode Surat</label>
                        <input type="text" placeholder="Contoh: SKD-05" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Kategori</label>
                        <select class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD] font-semibold text-slate-700">
                            <option>Kependudukan</option>
                            <option>Ekonomi & Usaha</option>
                            <option>Pernikahan</option>
                            <option>Sosial & Bantuan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Layanan Surat</label>
                    <input type="text" placeholder="Masukkan nama resmi jenis surat..." required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Persyaratan Dokumen (Pisahkan dengan koma)</label>
                    <textarea rows="3" placeholder="Scan KTP, Scan KK, Surat Pengantar RT/RW..." required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD]"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Estimasi SLA</label>
                        <input type="text" value="1 Hari Kerja" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Legalisasi Dokumen</label>
                        <select class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-[#F8FAFD]">
                            <option>PDF Tanda Tangan Elektronik (TTE) Elektronik (QR Code)</option>
                            <option>Tanda Tangan Basah Manual</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="flex-1 py-2.5 rounded-xl border text-xs font-bold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700">Simpan Layanan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

