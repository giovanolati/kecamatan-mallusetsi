@extends('layouts.public')

@section('title', 'Verifikasi Keabsahan Tanda Tangan Elektronik - Kecamatan Mallusetasi')
@section('meta_description', 'Portal verifikasi keabsahan dan integritas dokumen surat resmi yang menggunakan Tanda Tangan Elektronik Tanda Tangan Elektronik (Tanda Tangan Elektronik (TTE)) oleh Camat Mallusetasi, Kabupaten Barru.')
@section('meta_keywords', 'Verifikasi Tanda Tangan Elektronik (TTE), Tanda Tangan Elektronik Kecamatan Mallusetasi, Validasi Dokumen Resmi Barru, Cek Keaslian Surat QR')
@section('meta_robots', 'noindex, nofollow')
@section('no_nav_footer', true)

@section('content')

@php
    $heroBg = ($profil->hero_slides_data[0]['image_url'] ?? ($profile->hero_slides_data[0]['image_url'] ?? null)) 
        ?: asset('images/hero/kantor-camat.jpg');
@endphp

<div class="relative min-h-screen bg-[#030D1B] overflow-hidden py-10 sm:py-14">
    <!-- Foto Kantor Kecamatan di Belakang Card Sesuai Laman Berita -->
    <div 
        class="absolute inset-0 z-0 bg-cover bg-center pointer-events-none transform scale-105 transition-transform duration-1000 opacity-40 mix-blend-luminosity"
        style="background-image: url('{{ $heroBg }}');"
    ></div>

    <!-- Gradient Vignette Sesuai Laman Berita -->
    <div class="absolute inset-0 z-0 bg-gradient-to-r from-[#030D1B]/90 via-[#071D3E]/70 to-[#030D1B]/85 pointer-events-none"></div>
    <div class="absolute inset-0 z-0 bg-gradient-to-b from-[#030D1B]/60 via-transparent to-transparent pointer-events-none"></div>

    <!-- Ambient Glow Sudut Sesuai Laman Berita -->
    <div class="absolute -top-32 -left-32 w-80 h-80 bg-blue-600/25 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-sky-400/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Official Minimal Brand Header (Glass Badge) -->
        <div class="text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 bg-white/10 backdrop-blur-md px-5 py-2.5 rounded-2xl border border-white/20 shadow-lg hover:bg-white/15 transition-all">
                <img src="{{ asset('images/logo-barru.png') }}" alt="Logo Barru" class="h-11 w-auto object-contain drop-shadow">
                <div class="text-left">
                    <span class="block text-[10px] font-extrabold text-sky-300 uppercase tracking-widest leading-none">PEMERINTAH KABUPATEN BARRU</span>
                    <span class="block text-base sm:text-lg font-black text-white tracking-tight leading-tight">KECAMATAN MALLUSETASI</span>
                </div>
            </a>
        </div>

    @php
        $isValid = false;
        $isRevoked = false;
        $isNotFound = false;

        if ($signature) {
            if ($signature->status === 'valid') {
                $isValid = true;
            } elseif ($signature->status === 'revoked') {
                $isRevoked = true;
            } else {
                $isValid = true;
            }
            $signerName = $signature->signer_name ?? 'Cakke, S.Kom';
            $signerPosition = $signature->signer_position ?? 'Camat Mallusetasi';
            $signerNip = $signature->signer_nip ?? '198105142006041014';
            $workUnit = $signature->work_unit ?? 'Kecamatan Mallusetasi';
            $institution = $signature->institution ?? 'Pemerintah Kabupaten Barru';
            $signedAt = $signature->signed_at ? $signature->signed_at->translatedFormat('l, d F Y, H:i:s') . ' WITA' : '-';
            $letterNumber = $signature->letter_number ?? ($letter->letter_number ?? '-');
            $tteId = $signature->tte_id;
            $sha256Hash = $signature->sha256_hash;
            $docTitle = $signature->letter_title ?? ($letter->service_type_label ?? 'Naskah Dinas Resmi');
            $applicant = $signature->applicant_name ?? ($letter->applicant_name ?? '-');
            $authAuthority = $signature->certification_authority ?? 'Pemerintah Kabupaten Barru';
        } elseif ($letter && $letter->status === 'completed') {
            $isValid = true;
            $signerName = $profile->camat_name ?? 'Cakke, S.Kom';
            $signerPosition = 'Camat Mallusetasi';
            $signerNip = $profile->camat_nip ?? '198105142006041014';
            $workUnit = 'Kecamatan Mallusetasi';
            $institution = 'Pemerintah Kabupaten Barru';
            $signedAt = ($letter->approved_at ?? $letter->updated_at ?? now())->translatedFormat('l, d F Y, H:i:s') . ' WITA';
            $letterNumber = $letter->letter_number ?? '-';
            $tteId = 'TTE-MLS-' . ($letter->id ?? 'DOC');
            $sha256Hash = $letter->tte_hash ?? $hash;
            $docTitle = $letter->service_type_label ?? 'Naskah Dinas Resmi';
            $applicant = $letter->applicant_name ?? '-';
            $authAuthority = 'Pemerintah Kabupaten Barru';
        } else {
            $isNotFound = true;
            $tteId = $hash;
            $sha256Hash = $hash;
        }
    @endphp

    <!-- Card Verifikasi Utama -->
    <div class="bg-white rounded-3xl border border-white/20 shadow-2xl overflow-hidden backdrop-blur-sm" data-aos="zoom-in" data-aos-duration="600">
        
        @if($isValid)
            <!-- HEADER: ASLI & TERVERIFIKASI SAH (Gaya Laman Berita) -->
            <div class="relative overflow-hidden bg-[#030D1B] p-8 sm:p-10 text-white text-center">
                <!-- Foto Kantor Kecamatan di Belakang Header -->
                <div 
                    class="absolute inset-0 z-0 bg-cover bg-center pointer-events-none transform scale-105 opacity-25 mix-blend-luminosity"
                    style="background-image: url('{{ $heroBg }}');"
                ></div>

                <!-- Gradient Vignette -->
                <div class="absolute inset-0 z-0 bg-gradient-to-r from-[#030D1B]/90 via-[#071D3E]/75 to-[#030D1B]/85 pointer-events-none"></div>
                <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/50 to-transparent pointer-events-none"></div>

                <div class="relative z-10 space-y-3">
                    <div class="w-16 h-16 rounded-2xl bg-emerald-500/90 text-white flex items-center justify-center text-3xl mx-auto shadow-xl shadow-emerald-500/40 border border-white/20">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-bold text-emerald-300 tracking-wider uppercase shadow-xs">
                        STATUS: TERVERIFIKASI SAH · DOKUMEN ASLI
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight drop-shadow-md">
                        Tanda Tangan Elektronik (TTE) Terverifikasi Sah
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-200 max-w-lg mx-auto leading-relaxed drop-shadow-xs">
                        Naskah dinas ini terdaftar secara sah pada basis data Pemerintah Kecamatan Mallusetasi, Kabupaten Barru sesuai tata naskah dinas elektronik resmi.
                    </p>
                </div>
            </div>

        @elseif($isRevoked)
            <!-- HEADER: DICABUT / TIDAK BERLAKU -->
            <div class="relative overflow-hidden bg-[#030D1B] p-8 sm:p-10 text-white text-center">
                <div 
                    class="absolute inset-0 z-0 bg-cover bg-center pointer-events-none transform scale-105 opacity-20 mix-blend-luminosity"
                    style="background-image: url('{{ $heroBg }}');"
                ></div>
                <div class="absolute inset-0 z-0 bg-gradient-to-r from-[#030D1B]/90 via-[#071D3E]/75 to-[#030D1B]/85 pointer-events-none"></div>
                <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-amber-400/50 to-transparent pointer-events-none"></div>

                <div class="relative z-10 space-y-3">
                    <div class="w-16 h-16 rounded-2xl bg-amber-500/90 text-white flex items-center justify-center text-3xl mx-auto shadow-xl shadow-amber-500/40 border border-white/20">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-bold text-amber-300 tracking-wider uppercase shadow-xs">
                        <i class="fa-solid fa-ban"></i> STATUS: DOKUMEN DICABUT / TIDAK BERLAKU
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight drop-shadow-md">
                        Tanda Tangan Elektronik Telah Dicabut
                    </h1>
                    <p class="text-xs sm:text-sm text-amber-100 max-w-lg mx-auto leading-relaxed">
                        Tanda tangan elektronik pada naskah ini sebelumnya pernah diterbitkan namun telah ditarik/dicabut oleh instansi penerbit.
                    </p>
                </div>
            </div>

        @else
            <!-- HEADER: TIDAK DITEMUKAN / TIDAK VALID -->
            <div class="relative overflow-hidden bg-[#030D1B] p-8 sm:p-10 text-white text-center">
                <div 
                    class="absolute inset-0 z-0 bg-cover bg-center pointer-events-none transform scale-105 opacity-20 mix-blend-luminosity"
                    style="background-image: url('{{ $heroBg }}');"
                ></div>
                <div class="absolute inset-0 z-0 bg-gradient-to-r from-[#030D1B]/90 via-[#071D3E]/75 to-[#030D1B]/85 pointer-events-none"></div>
                <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-rose-400/50 to-transparent pointer-events-none"></div>

                <div class="relative z-10 space-y-3">
                    <div class="w-16 h-16 rounded-2xl bg-rose-600/90 text-white flex items-center justify-center text-3xl mx-auto shadow-xl shadow-rose-600/40 border border-white/20">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-[11px] font-bold text-rose-300 tracking-wider uppercase shadow-xs">
                        <i class="fa-solid fa-shield-slash"></i> STATUS: TIDAK DITEMUKAN / TIDAK VALID
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight drop-shadow-md">
                        Dokumen Tidak Terverifikasi
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-200 max-w-lg mx-auto leading-relaxed">
                        ID Tanda Tangan Elektronik (TTE) atau Nilai Hash <code class="bg-white/10 border border-white/20 px-2 py-0.5 rounded text-sky-200 font-mono">{{ $hash }}</code> tidak ditemukan dalam basis data resmi persuratan Kecamatan Mallusetasi. Waspada terhadap indikasi dokumen palsu atau tidak resmi.
                    </p>
                </div>
            </div>
        @endif

        <!-- Body Detail Dokumen -->
        <div class="p-6 sm:p-10 space-y-8">
            
            @if($isValid || $isRevoked)
                <!-- 1. Metadata Pejabat Penandatangan -->
                <div class="space-y-4">
                    <div class="border-b border-slate-200 pb-3">
                        <div class="text-[11px] font-extrabold text-blue-700 tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-stamp text-blue-600 text-sm"></i>
                            <span>Ditandatangani Oleh :</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        
                        <!-- Nama Pejabat -->
                        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-100 space-y-1">
                            <span class="text-slate-500 block text-[11px] font-semibold">Nama Pejabat:</span>
                            <span class="font-black text-[#0B2247] text-sm tracking-wide">{{ $signerName }}</span>
                        </div>

                        <!-- Jabatan -->
                        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-100 space-y-1">
                            <span class="text-slate-500 block text-[11px] font-semibold">Jabatan:</span>
                            <span class="font-bold text-slate-900 text-sm">{{ $signerPosition }}</span>
                        </div>

                        <!-- Unit Kerja -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-1">
                            <span class="text-slate-500 block text-[11px] font-semibold">Unit Kerja:</span>
                            <span class="font-bold text-slate-900 text-sm">{{ $workUnit }}</span>
                        </div>

                        <!-- Instansi -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-1">
                            <span class="text-slate-500 block text-[11px] font-semibold">Instansi:</span>
                            <span class="font-bold text-slate-900 text-sm">{{ $institution }}</span>
                        </div>

                        <!-- NIP -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-1">
                            <span class="text-slate-500 block text-[11px] font-semibold">NIP Pejabat:</span>
                            <span class="font-mono font-bold text-slate-900 text-sm tracking-wider">{{ $signerNip }}</span>
                        </div>

                        <!-- Ditandatangani Pada -->
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-1">
                            <span class="text-slate-500 block text-[11px] font-semibold">Ditandatangani pada:</span>
                            <span class="font-bold text-emerald-800 text-sm flex items-center gap-1.5">
                                <i class="fa-regular fa-clock text-emerald-600"></i>
                                {{ $signedAt }}
                            </span>
                        </div>

                    </div>
                </div>

                <!-- Nilai Hash (Integritas Dokumen) -->
                <div class="space-y-3 pt-2">
                    <div class="text-[11px] font-extrabold text-blue-700 tracking-wider border-b border-slate-200 pb-3 flex items-center gap-2">
                        <i class="fa-solid fa-fingerprint text-blue-600 text-sm"></i>
                        <span>Nilai Hash</span>
                    </div>

                    <div class="p-5 rounded-2xl bg-white border border-slate-200 text-slate-800 space-y-2.5 shadow-xs">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-800 font-bold flex items-center gap-2">
                                <i class="fa-solid fa-fingerprint text-base text-blue-600"></i> Nilai Hash Integritas Naskah:
                            </span>
                            <button type="button" onclick="navigator.clipboard.writeText('{{ $sha256Hash }}'); window.showFloatingAlert?.('success', 'Nilai Hash berhasil disalin ke clipboard!', 'Berhasil Disalin');" class="text-slate-600 hover:text-slate-900 text-[11px] font-medium inline-flex items-center gap-1 transition-colors bg-slate-100 hover:bg-slate-200 px-2.5 py-1 rounded-lg border border-slate-200 cursor-pointer">
                                <i class="fa-regular fa-copy"></i> Salin Hash
                            </button>
                        </div>
                        <div class="font-mono text-xs text-emerald-700 break-all select-all leading-relaxed p-3 bg-slate-50 rounded-xl border border-slate-200">
                            {{ $sha256Hash }}
                        </div>
                        <div class="text-[11px] text-slate-500 leading-normal flex items-start gap-1.5 pt-1">
                            <i class="fa-solid fa-circle-info text-blue-500 mt-0.5"></i>
                            <span>Nilai hash di atas dihitung bit-demi-bit langsung dari berkas PDF dokumen resmi. Setiap perubahan sekecil apa pun pada dokumen akan mengubah nilai hash ini secara total.</span>
                        </div>
                    </div>
                </div>

                @if($isRevoked && $signature->revocation_reason)
                <!-- Detail Alasan Pencabutan -->
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs space-y-1">
                    <span class="font-bold text-amber-900 block">Catatan / Alasan Pencabutan:</span>
                    <p class="text-amber-800">{{ $signature->revocation_reason }}</p>
                    <span class="text-[10px] text-amber-600 block pt-1">Dicabut pada: {{ $signature->revoked_at ? $signature->revoked_at->translatedFormat('d F Y, H:i:s') . ' WITA' : '-' }}</span>
                </div>
                @endif

            @else
                <!-- Peringatan Tidak Ditemukan -->
                <div class="p-6 rounded-2xl bg-rose-50 border border-rose-200 text-xs space-y-3">
                    <div class="font-bold text-rose-900 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600 text-base"></i>
                        <span>Informasi Verifikasi Tidak Tersedia</span>
                    </div>
                    <p class="text-rose-800 leading-relaxed">
                        Data tanda tangan elektronik dengan kata kunci <strong>{{ $hash }}</strong> tidak tercatat pada pangkalan data Kecamatan Mallusetasi. Kemungkinan penyebab:
                    </p>
                    <ul class="list-disc list-inside text-rose-700 space-y-1 pl-1">
                        <li>QR Code atau URL verifikasi salah atau rusak saat dipindai.</li>
                        <li>Dokumen bukan dokumen resmi yang diterbitkan oleh Kecamatan Mallusetasi.</li>
                        <li>Dokumen telah kedaluwarsa atau ditiadakan dari sistem.</li>
                    </ul>
                </div>
            @endif

            <!-- 3. FITUR INTERAKTIF: UJI INTEGRITAS BERKAS PDF SECARA NYATA (LIVE INTEGRITY CHECK) -->
            <div class="pt-4 border-t border-slate-200">
                <div class="max-w-xl mx-auto bg-gradient-to-br from-slate-50 to-blue-50/40 rounded-2xl border-2 border-dashed border-blue-200 p-4 sm:p-5 space-y-3">
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900 flex items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-blue-600"></i>
                            <span>Verifikasi keaslian berkas</span>
                        </h2>
                    </div>

                    <p class="text-[11px] text-slate-600 leading-relaxed">
                        Unggah berkas PDF surat untuk menguji keasliannya secara langsung melalui pencocokan nilai hash resmi.
                    </p>

                    <!-- Form Upload / Drag & Drop -->
                    <form id="integrityForm" class="space-y-3" onsubmit="return false;">
                        @csrf
                        <input type="hidden" name="tte_id" value="{{ $tteId ?? $hash }}">

                        <div id="dropZone" class="cursor-pointer border-2 border-dashed border-blue-300 hover:border-blue-500 bg-white rounded-xl p-4 text-center transition-all group">
                            <input type="file" id="pdfFileInput" name="document" accept=".pdf,application/pdf" class="hidden">
                            <div class="space-y-1.5">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 group-hover:bg-blue-100 text-blue-600 flex items-center justify-center text-base mx-auto transition-colors">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </div>
                                <div class="text-[11px] font-bold text-slate-800">
                                    <span class="text-blue-600 underline">Klik untuk memilih berkas PDF</span> atau seret ke sini
                                </div>
                                <p class="text-[10px] text-slate-400" id="selectedFileName">
                                    Format .pdf maks 15 MB
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <button type="button" id="btnCheckIntegrity" class="w-full sm:w-auto px-4 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white font-bold text-[11px] shadow-sm shadow-blue-700/20 transition-all flex items-center justify-center gap-1.5 disabled:opacity-50 cursor-pointer">
                                <i class="fa-solid fa-magnifying-glass-chart"></i>
                                <span>Uji Keaslian Dokumen Sekarang</span>
                            </button>
                            <button type="button" id="btnResetIntegrity" class="hidden text-[11px] text-slate-500 hover:text-slate-800 font-semibold px-2.5 py-1.5 cursor-pointer">
                                Reset
                            </button>
                        </div>
                    </form>

                    <!-- Hasil Uji Integritas Realtime -->
                    <div id="integrityResult" class="hidden space-y-4 p-5 rounded-2xl border transition-all text-xs">
                        <div class="flex items-center gap-3">
                            <div id="resultIcon" class="w-10 h-10 rounded-xl flex items-center justify-center text-lg flex-shrink-0"></div>
                            <div>
                                <div id="resultBadge" class="text-[10px] font-extrabold uppercase tracking-wider"></div>
                                <div id="resultStatus" class="font-extrabold text-sm sm:text-base"></div>
                            </div>
                        </div>

                        <p id="resultMessage" class="leading-relaxed"></p>

                        <!-- Box Hash Comparison -->
                        <div class="space-y-2 pt-2 border-t border-slate-200/60 font-mono text-[11px]">
                            <div>
                                <span class="text-slate-500 font-sans block text-[10px] font-bold">Nilai Hash Berkas yang Anda Unggah:</span>
                                <div id="resUploadedHash" class="p-2 rounded-lg bg-slate-100 text-slate-800 break-all select-all border border-slate-200"></div>
                            </div>
                            <div id="resRecordedHashContainer">
                                <span class="text-slate-500 font-sans block text-[10px] font-bold">Nilai Hash Dokumen Sah Terdaftar:</span>
                                <div id="resRecordedHash" class="p-2 rounded-lg bg-slate-100 text-slate-800 break-all select-all border border-slate-200"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="text-center pt-2">
                <a href="{{ route('home') }}" class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md transition-all inline-flex items-center gap-2">
                    <i class="fa-solid fa-house"></i>
                    <span>Kembali ke Portal Kecamatan Mallusetasi</span>
                </a>
            </div>

        </div>

    </div>

    <!-- Minimal Standalone Footer Note -->
    <p class="text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} Pemerintah Kecamatan Mallusetasi, Kabupaten Barru - Layanan Verifikasi Tanda Tangan Elektronik (TTE) Resmi
    </p>

    </div>
</div>

<!-- SCRIPT UJI INTEGRITAS REALTIME -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('pdfFileInput');
    const selectedFileName = document.getElementById('selectedFileName');
    const btnCheck = document.getElementById('btnCheckIntegrity');
    const btnReset = document.getElementById('btnResetIntegrity');
    const resultBox = document.getElementById('integrityResult');
    const resultIcon = document.getElementById('resultIcon');
    const resultBadge = document.getElementById('resultBadge');
    const resultStatus = document.getElementById('resultStatus');
    const resultMessage = document.getElementById('resultMessage');
    const resUploadedHash = document.getElementById('resUploadedHash');
    const resRecordedHash = document.getElementById('resRecordedHash');
    const resRecordedContainer = document.getElementById('resRecordedHashContainer');

    // Click dropzone to open file dialog
    dropZone.addEventListener('click', () => fileInput.click());

    // Drag and drop event listeners
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.add('border-blue-500', 'bg-blue-50/50');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.remove('border-blue-500', 'bg-blue-50/50');
        });
    });

    dropZone.addEventListener('drop', (e) => {
        if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
            fileInput.files = e.dataTransfer.files;
            handleFileSelected();
        }
    });

    fileInput.addEventListener('change', handleFileSelected);

    function handleFileSelected() {
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
                window.showFloatingAlert?.('warning', 'Silakan pilih berkas dalam format PDF (.pdf).', 'Format Berkas Tidak Valid');
                fileInput.value = '';
                return;
            }
            selectedFileName.textContent = '';
            const nameSpan = document.createElement('span');
            nameSpan.className = 'font-bold text-blue-700';
            nameSpan.textContent = file.name;
            selectedFileName.appendChild(nameSpan);
            selectedFileName.appendChild(document.createTextNode(` (${(file.size / 1024).toFixed(1)} KB)`));
        }
    }

    btnCheck.addEventListener('click', async function () {
        if (!fileInput.files || fileInput.files.length === 0) {
            window.showFloatingAlert?.('warning', 'Silakan pilih berkas PDF terlebih dahulu.', 'Berkas Belum Dipilih');
            fileInput.click();
            return;
        }

        const formData = new FormData();
        formData.append('document', fileInput.files[0]);
        formData.append('tte_id', document.querySelector('input[name="tte_id"]').value);
        formData.append('_token', '{{ csrf_token() }}');

        btnCheck.disabled = true;
        btnCheck.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> <span>Menghitung Hash & Memverifikasi...</span>`;

        try {
            const response = await fetch("{{ route('verify-tte.check-integrity') }}", {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();
            showResult(data);
        } catch (error) {
            console.error('Integrity check error:', error);
            window.showFloatingAlert?.('error', 'Terjadi kesalahan saat memeriksa berkas. Silakan coba lagi.', 'Gagal Memeriksa Berkas');
        } finally {
            btnCheck.disabled = false;
            btnCheck.innerHTML = `<i class="fa-solid fa-magnifying-glass-chart"></i> <span>Uji Keaslian Dokumen Sekarang</span>`;
            btnReset.classList.remove('hidden');
        }
    });

    function showResult(data) {
        resultBox.classList.remove('hidden', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-900', 'bg-rose-50', 'border-rose-200', 'text-rose-900', 'bg-amber-50', 'border-amber-200', 'text-amber-900');

        if (typeof resUploadedHash !== 'undefined' && resUploadedHash) {
            resUploadedHash.textContent = data.uploaded_hash || '-';
        }
        if (typeof resRecordedContainer !== 'undefined' && resRecordedContainer && typeof resRecordedHash !== 'undefined' && resRecordedHash) {
            if (data.recorded_hash) {
                resRecordedContainer.classList.remove('hidden');
                resRecordedHash.textContent = data.recorded_hash;
            } else {
                resRecordedContainer.classList.add('hidden');
            }
        }

        if (data.is_valid) {
            resultBox.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-900');
            resultIcon.className = 'w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-lg flex-shrink-0';
            resultIcon.innerHTML = '<i class="fa-solid fa-circle-check"></i>';
            resultBadge.className = 'text-[10px] font-extrabold uppercase tracking-wider text-emerald-700';
            resultBadge.textContent = 'HASIL: ASLI & BELUM DIMODIFIKASI';
            resultStatus.className = 'font-extrabold text-sm sm:text-base text-emerald-950';
            resultStatus.textContent = 'Integritas Berkas Terbukti 100% Otentik';
        } else {
            resultBox.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-900');
            resultIcon.className = 'w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center text-lg flex-shrink-0';
            resultIcon.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i>';
            resultBadge.className = 'text-[10px] font-extrabold uppercase tracking-wider text-rose-700';
            resultBadge.textContent = 'HASIL: TIDAK COCOK / PERINGATAN INTEGRITAS';
            resultStatus.className = 'font-extrabold text-sm sm:text-base text-rose-950';
            resultStatus.textContent = data.status || 'Berkas Telah Dimodifikasi atau Tidak Terdaftar';
        }

        resultMessage.textContent = data.message;
        resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    btnReset.addEventListener('click', function () {
        fileInput.value = '';
        selectedFileName.innerHTML = 'Format .pdf maks 15 MB';
        resultBox.classList.add('hidden');
        btnReset.classList.add('hidden');
    });
});
</script>
@endsection
