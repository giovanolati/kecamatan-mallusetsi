@extends('layouts.admin')

@section('title', 'Detail Permohonan & Approval Tanda Tangan Elektronik (TTE) - ' . ($letter->tracking_code ?? 'MLS-202611-001'))
@section('page_title', 'Verifikasi & Penerbitan Surat Resmi')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <div>
        <a href="{{ route('admin.letters.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-blue-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Surat</span>
        </a>
    </div>

    <!-- Top Header Status Card -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4" data-aos="fade-down" data-aos-duration="600">
        <div>
            <div class="flex items-center gap-3">
                <span class="text-2xl font-black text-[#0B2247] font-mono">{{ $letter->tracking_code }}</span>
                @include('admin.partials.badge', [
                    'status' => $letter->status,
                    'text' => $letter->status_badge['label'] ?? ucfirst($letter->status),
                    'size' => 'md'
                ])
            </div>
            <div class="text-xs text-slate-500 mt-1">
                Diajukan oleh <strong class="text-slate-800">{{ $letter->applicant_name }}</strong> pada {{ $letter->created_at->translatedFormat('d F Y, H:i') }} WITA
            </div>
        </div>

        @if (!$letter->isGenerated())
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('admin.letters.edit', $letter->id) }}" class="px-4 py-2.5 rounded-2xl border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold text-xs flex items-center gap-1.5 transition-colors shadow-2xs">
                    <i class="fa-solid fa-pen-to-square text-blue-600"></i>
                    <span>Edit Data Surat</span>
                </a>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left Column: Data Pemohon & Berkas (Col 7) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6" data-aos="fade-right" data-aos-duration="700" data-aos-delay="100">
            <div>
                <h3 class="font-bold text-[#0B2247] text-base mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-id-card text-blue-600"></i> Data Identitas Pemohon
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block mb-1">Nama Lengkap Pemohon:</span>
                        <span class="font-bold text-slate-900 text-sm">{{ $letter->applicant_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Nomor Induk Kependudukan (NIK):</span>
                        <span class="font-mono font-bold text-slate-900 text-sm">{{ $letter->nik }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block mb-1">Tempat, Tanggal Lahir:</span>
                        <span class="font-semibold text-slate-800">{{ $letter->birth_place ?? 'Palanro' }}, {{ \Carbon\Carbon::parse($letter->birth_date ?? '1995-01-01')->translatedFormat('d F Y') }}</span>
                    </div>
                    @if($letter->religion)
                    <div>
                        <span class="text-slate-400 block mb-1">Agama:</span>
                        <span class="font-semibold text-slate-800">{{ $letter->religion }}</span>
                    </div>
                    @endif
                    @if($letter->job)
                    <div>
                        <span class="text-slate-400 block mb-1">Pekerjaan:</span>
                        <span class="font-semibold text-slate-800">{{ $letter->job }}</span>
                    </div>
                    @endif
                    <div>
                        <span class="text-slate-400 block mb-1">Nomor Telepon / WhatsApp:</span>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $letter->phone_number ?? '08123456789') }}" target="_blank" class="font-mono font-bold text-emerald-600 hover:underline inline-flex items-center gap-1">
                            <i class="fa-brands fa-whatsapp text-sm"></i> {{ $letter->phone_number ?? '-' }}
                        </a>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-slate-400 block mb-1">Wilayah Domisili Asal:</span>
                        <span class="font-bold text-[#0B2247]">{{ $letter->village->name ?? '-' }} ({{ $letter->village->type ?? 'Desa/Kel.' }}), Kec. Mallusetasi</span>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-slate-400 block mb-1">Alamat KTP Lengkap:</span>
                        <span class="font-medium text-slate-800">{{ $letter->address ?? '-' }}</span>
                    </div>
                    @if($letter->marriage_location)
                    <div class="sm:col-span-2">
                        <span class="text-slate-400 block mb-1">Lokasi Pernikahan / KUA:</span>
                        <span class="font-bold text-emerald-700">{{ $letter->marriage_location }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <h3 class="font-bold text-[#0B2247] text-base mb-4 pb-2 border-b border-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-file-lines text-blue-600"></i> Detail Permohonan Surat
                </h3>

                <div class="space-y-4 text-xs">
                    <div>
                        <span class="text-slate-400 block mb-1">Jenis Layanan Persuratan:</span>
                        <span class="font-bold text-blue-600 text-sm">{{ $letter->service_type_label ?? 'Layanan Persuratan' }}</span>
                    </div>

                    <div>
                        <span class="text-slate-400 block mb-1">Keterangan / Keperluan Pemohon:</span>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-slate-700 leading-relaxed font-medium">
                            {{ $letter->sub_type_note ?: 'Tidak ada keterangan tambahan dari pemohon.' }}
                        </div>
                    </div>

                    @if($letter->service_type === 'izin_fasilitas_umum')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 bg-blue-50/60 rounded-2xl border border-blue-100 text-xs">
                            <div>
                                <span class="text-slate-500 block mb-0.5 font-semibold">Jenis Fasilitas Diminta:</span>
                                <span class="font-bold text-slate-900">{{ $letter->facility_type ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block mb-0.5 font-semibold">Lokasi / Tempat Fasilitas:</span>
                                <span class="font-bold text-slate-900">{{ $letter->facility_location ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block mb-0.5 font-semibold">Hari / Tanggal Penggunaan:</span>
                                <span class="font-bold text-slate-900">{{ $letter->usage_date ? \Carbon\Carbon::parse($letter->usage_date)->translatedFormat('l, d F Y') : '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 block mb-0.5 font-semibold">Waktu Penggunaan:</span>
                                <span class="font-bold text-slate-900">{{ $letter->usage_time ? $letter->usage_time . ' WITA' : '-' }}</span>
                            </div>
                            @if($letter->reference_number)
                            <div>
                                <span class="text-slate-500 block mb-0.5 font-semibold">No. Surat Permohonan Pemohon:</span>
                                <span class="font-bold text-slate-900 font-mono">{{ $letter->reference_number }}</span>
                            </div>
                            @endif
                            @if($letter->reference_date)
                            <div>
                                <span class="text-slate-500 block mb-0.5 font-semibold">Tgl. Surat Permohonan:</span>
                                <span class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($letter->reference_date)->translatedFormat('d F Y') }}</span>
                            </div>
                            @endif
                            <div class="sm:col-span-2">
                                <span class="text-slate-500 block mb-0.5 font-semibold">Uraian Keperluan Penggunaan:</span>
                                <span class="text-slate-800 leading-relaxed">{{ $letter->purpose_description ?? '-' }}</span>
                            </div>
                        </div>
                    @endif

                    @if(isset($letter->letter_number) && $letter->letter_number)
                        <div>
                            <span class="text-slate-400 block mb-1">Nomor Surat Resmi Diterbitkan:</span>
                            <span class="font-mono font-black text-slate-900 text-sm">{{ $letter->letter_number }}</span>
                        </div>
                    @endif

                    @if(isset($letter->tte_hash) && $letter->tte_hash)
                        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200 space-y-3">
                            <div class="flex items-center justify-between gap-2 border-b border-blue-200/70 pb-2">
                                <span class="text-[11px] font-extrabold text-blue-900 uppercase tracking-wider flex items-center gap-1.5">
                                    <i class="fa-solid fa-stamp text-blue-600"></i>
                                    <span>Tanda Tangan Elektronik (TTE)</span>
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    Terverifikasi Sah
                                </span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Jabatan:</span>
                                    <span class="font-bold text-slate-800">Camat Mallusetasi</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Unit Kerja:</span>
                                    <span class="font-bold text-slate-800">Kecamatan Mallusetasi</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Instansi:</span>
                                    <span class="font-bold text-slate-800">Pemerintah Kabupaten Barru</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Ditandatangani pada:</span>
                                    <span class="font-bold text-slate-800">{{ $letter->approved_at ? \Carbon\Carbon::parse($letter->approved_at)->translatedFormat('l, d F Y, H:i:s') . ' WITA' : '-' }}</span>
                                </div>
                            </div>
                            <div class="pt-2 border-t border-blue-200/70">
                                <span class="text-slate-400 block text-[10px] mb-1 font-semibold">Nilai Hash (SHA-256 Integritas Dokumen):</span>
                                <div class="font-mono text-[10px] text-blue-950 bg-white p-2.5 rounded-xl border border-blue-200 break-all select-all">
                                    {{ $letter->tte_hash }}
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($letter->attachment_url)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-extrabold text-slate-800 flex items-center gap-1.5">
                                    <i class="fa-solid fa-paperclip text-blue-600"></i>
                                    <span>Berkas Lampiran / Persyaratan Pemohon</span>
                                </span>
                                <div class="flex items-center gap-2">
                                    <a href="{{ $letter->attachment_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-bold transition-colors">
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                                        <span>Buka Berkas</span>
                                    </a>
                                    <a href="{{ $letter->attachment_url }}" download class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-200/70 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition-colors">
                                        <i class="fa-solid fa-download text-[10px]"></i>
                                        <span>Unduh</span>
                                    </a>
                                </div>
                            </div>
                            @if(in_array($letter->attachment_extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true))
                                <a href="{{ $letter->attachment_url }}" target="_blank" rel="noopener noreferrer" class="block rounded-xl overflow-hidden border border-slate-200 bg-white p-2 hover:border-blue-300 transition-colors">
                                    <img src="{{ $letter->attachment_url }}" alt="Lampiran Persyaratan Pemohon" class="max-h-64 w-full object-contain rounded-lg">
                                </a>
                            @else
                                <div class="flex items-center gap-3 p-3 rounded-xl bg-white border border-slate-200">
                                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg shrink-0">
                                        <i class="fa-solid fa-file-pdf"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs font-bold text-slate-800 truncate">{{ basename($letter->attachment_path) }}</div>
                                        <div class="text-[11px] text-slate-400">Klik "Buka Berkas" untuk melihat isi dokumen PDF.</div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if(!empty($letter->rejection_reason) || ($letter->status === 'rejected' && !empty($letter->admin_notes)))
                        <div>
                            <span class="text-rose-600 font-bold block mb-1 text-xs flex items-center gap-1.5">
                                <i class="fa-solid fa-circle-xmark text-rose-500"></i>
                                <span>Alasan Penolakan dari Petugas:</span>
                            </span>
                            <div class="p-3.5 bg-rose-50 rounded-2xl border border-rose-200 text-rose-950 text-xs leading-relaxed font-medium">
                                {{ $letter->rejection_reason ?: $letter->admin_notes }}
                            </div>
                        </div>
                    @endif

                    @if(!empty($letter->admin_notes) && $letter->status !== 'rejected' && $letter->admin_notes !== $letter->rejection_reason)
                        <div>
                            <span class="text-slate-500 font-bold block mb-1 text-xs flex items-center gap-1.5">
                                <i class="fa-solid fa-note-sticky text-amber-500"></i>
                                <span>Catatan Operator / Disposisi Camat:</span>
                            </span>
                            <div class="p-3.5 bg-amber-50 rounded-2xl border border-amber-200 text-amber-900 text-xs leading-relaxed">
                                {{ $letter->admin_notes }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Approval & Action Panel (Col 5) - Fixed / Sticky -->
        <div 
            class="lg:col-span-5 lg:sticky lg:top-24 lg:self-start space-y-6 max-h-[calc(100vh-7rem)] overflow-y-auto pr-1 custom-card-scroll z-20"
            style="position: -webkit-sticky; position: sticky; top: 6rem; align-self: flex-start;"
        >
            @if ($letter->status === 'completed' && $letter->pdf_file_path)
                <!-- Download PDF Box in Action Panel -->
                <div class="bg-gradient-to-br from-emerald-600 to-teal-700 rounded-3xl p-6 text-white shadow-lg space-y-3.5 border border-emerald-500/30" data-aos="fade-left">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-xl shrink-0 shadow-inner">
                            <i class="fa-solid fa-file-pdf text-amber-300"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm leading-tight">Dokumen PDF Resmi Telah Terbit</h4>
                            <p class="text-[11px] text-emerald-100 mt-0.5">Bersertifikat Tanda Tangan Elektronik (TTE) Camat Mallusetasi</p>
                        </div>
                    </div>
                    <p class="text-xs text-emerald-50/90 leading-relaxed">
                        Dokumen resmi persuratan telah menggunakan Tanda Tangan Elektronik (TTE) dan siap diunduh atau dicetak kapan saja.
                    </p>
                    <div class="pt-1 flex flex-col sm:flex-row gap-2">
                        <a href="{{ route('admin.letters.download-pdf', $letter->id) }}" class="flex-1 py-3 px-4 rounded-xl bg-white text-emerald-800 hover:bg-emerald-50 font-extrabold text-xs shadow-md flex items-center justify-center gap-2 transition-all">
                            <i class="fa-solid fa-download text-sm"></i>
                            <span>Unduh PDF Resmi</span>
                        </a>
                    </div>
                    @if(!empty($letter->google_drive_file_url))
                        <div class="pt-2 border-t border-white/15 flex items-center justify-between gap-2 text-[11px] text-emerald-100">
                            <span class="inline-flex items-center gap-1.5 font-semibold">
                                <i class="fa-brands fa-google-drive text-amber-300"></i>
                                <span>Tersimpan di Google Drive pemohon</span>
                            </span>
                            <a href="{{ $letter->google_drive_file_url }}" target="_blank" rel="noopener noreferrer" class="underline font-bold text-white hover:text-amber-200 shrink-0">
                                Lihat File
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Unified Approval, TTE Generator & Status Box -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-xs">
                <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-stamp"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Penerbitan Surat & Tanda Tangan Elektronik (TTE)</h3>
                        <p class="text-[11px] text-slate-500">Generate PDF resmi otomatis dengan QR Code Tanda Tangan Elektronik (TTE) Camat</p>
                    </div>
                </div>

                @php
                    $suggestedCode = match ($letter->service_type ?? '') {
                        'rekomendasi_nikah', 'dispensasi_nikah' => '400.8.1/   /Kec. Mallusetasi',
                        'izin_fasilitas_umum' => '000.1.4/   /Kec. Mallusetasi',
                        default => '000.1.4/   /Kec. Mallusetasi'
                    };
                    $hasUuidOrAutoNumber = $letter->letter_number && (preg_match('/\/[0-9a-f\-]{8,}\//i', $letter->letter_number) || preg_match('/\/00\d\//', $letter->letter_number));
                    $defaultNumber = ($letter->letter_number && !$hasUuidOrAutoNumber) ? $letter->letter_number : $suggestedCode;
                @endphp

                <form id="letterActionForm" action="{{ route('admin.letters.approve', $letter->id ?? 1) }}" method="POST" class="space-y-4 form-loading" data-loading-title="Menerbitkan Surat Resmi & Tanda Tangan Elektronik (TTE)" data-loading-message="Sedang menyusun dokumen PDF kedinasan Kecamatan Mallusetasi dan membubuhkan QR Code Tanda Tangan Elektronik (TTE) Camat...">
                    @csrf

                    <!-- 1. Nomor Surat Resmi -->
                    <div>
                        <label for="letter_number" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nomor Surat Resmi Sesuai Template
                        </label>
                        <input type="text" name="letter_number" id="letter_number" value="{{ old('letter_number', $defaultNumber) }}" class="block w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-900 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:bg-white transition-all">
                        <span class="text-[10px] text-slate-400 mt-1 block">Format standar template: <strong>000.1.4/   /Kec. Mallusetasi</strong> atau <strong>400.8.1/   /Kec. Mallusetasi</strong> (bagian <code>/   /</code> wajib dikosongkan untuk ditulis manual pakai pulpen).</span>
                    </div>

                    <!-- 2. Pilih Status Baru (di bawah nomor surat resmi) -->
                    <div>
                        <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Pilih Status Baru:
                        </label>
                        @if($letter->isGenerated())
                            <select id="status" disabled class="block w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-semibold text-slate-500 cursor-not-allowed">
                                <option value="completed" selected>Selesai / Terbitkan Tanda Tangan Elektronik (TTE) (Terkunci)</option>
                            </select>
                            <p class="text-[11px] text-amber-700 font-semibold mt-1.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-lock"></i>
                                <span>Status surat terkunci dan tidak dapat diubah lagi karena dokumen sudah di-generate.</span>
                            </p>
                        @else
                            <div class="relative" x-data="{
                                open: false,
                                selected: '{{ $letter->status ?? 'pending' }}',
                                options: [
                                    { value: 'pending', label: 'Menunggu Verifikasi (Pending)' },
                                    { value: 'processing', label: 'Sedang Diproses (Processing)' },
                                    { value: 'rejected', label: 'Ditolak / Perlu Perbaikan (Rejected)' },
                                    { value: 'completed', label: 'Selesai / Terbitkan Tanda Tangan Elektronik (TTE) (Completed)' }
                                ],
                                get currentLabel() {
                                    return (this.options.find(o => o.value === this.selected) || this.options[0]).label;
                                }
                            }" @click.outside="open = false">
                                <input type="hidden" name="status" id="status" :value="selected">
                                <button type="button" @click="open = !open"
                                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:bg-white transition-all flex items-center justify-between gap-2 cursor-pointer text-left">
                                    <span x-text="currentLabel" class="truncate"></span>
                                    <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-150 shrink-0" :class="open ? 'rotate-180' : ''"></i>
                                </button>
                                <div x-show="open" x-cloak
                                     class="absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg py-1 z-50 overflow-hidden">
                                    <template x-for="opt in options" :key="opt.value">
                                        <button type="button"
                                                @click="selected = opt.value; open = false"
                                                class="w-full px-3.5 py-2 text-left text-xs font-semibold flex items-center justify-between gap-2 transition-colors cursor-pointer"
                                                :class="selected === opt.value ? 'bg-blue-600 text-white' : 'text-slate-700 hover:bg-slate-100'">
                                            <span x-text="opt.label"></span>
                                            <i x-show="selected === opt.value" class="fa-solid fa-check text-[10px]"></i>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- 3. Catatan Tambahan Operator / Disposisi Camat -->
                    <div>
                        <label for="admin_notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5 flex items-center justify-between">
                            <span>Catatan Operator / Disposisi:</span>
                            <span class="text-[10px] font-normal text-slate-400 lowercase">(opsional / internal)</span>
                        </label>
                        <textarea name="admin_notes" id="admin_notes" rows="1" placeholder="Catatan internal operator atau disposisi Camat..." class="block w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:bg-white transition-all leading-relaxed">{{ old('admin_notes', ($letter->status !== 'rejected' && $letter->admin_notes !== $letter->rejection_reason) ? $letter->admin_notes : '') }}</textarea>
                    </div>

                    <!-- Hidden Input PIN Otorisasi TTE (Diisi otomatis via Pop-up Modal saat Generate TTE) -->
                    <input type="hidden" name="tte_pin" id="tte_pin_hidden" value="">

                    <!-- 4. Tombol Generate & Terbitkan TTE (PDF) - Membuka Pop-up PIN -->
                    <div class="space-y-1.5">
                        <button type="button" 
                                id="btnGenerateTte"
                                onclick="openTtePinModal()"
                                class="w-full py-3.5 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-file-circle-check text-amber-300"></i>
                            <span>{{ ($letter->status === 'completed' || $letter->tte_hash) ? 'Terbitkan Ulang Tanda Tangan Elektronik (TTE) (Generate Hash Baru)' : 'Generate & Terbitkan Tanda Tangan Elektronik (TTE) (PDF)' }}</span>
                        </button>
                        <p class="text-[10px] text-slate-500 text-center leading-normal">
                            <i class="fa-solid fa-shield-halved text-emerald-600"></i> Memerlukan verifikasi 6 digit PIN otorisasi Tanda Tangan Elektronik (TTE) Camat melalui pop-up sandi.
                        </p>
                    </div>

                    <!-- 5. Tombol Simpan Perubahan Status (Tanpa Perlu PIN) -->
                    @if($letter->isGenerated())
                        <button type="button"
                                disabled
                                class="w-full py-3 px-4 rounded-2xl border border-slate-200 bg-slate-100 text-slate-400 font-bold text-xs flex items-center justify-center gap-2 cursor-not-allowed">
                            <i class="fa-solid fa-lock"></i>
                            <span>Status Terkunci (Sudah Di-generate)</span>
                        </button>
                    @else
                        <button type="submit" 
                                formaction="{{ route('admin.letters.update-status', $letter->id ?? 1) }}"
                                formmethod="POST"
                                class="w-full py-3 px-4 rounded-2xl border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold text-xs shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-arrows-rotate text-blue-600"></i>
                            <span>Simpan Perubahan Status</span>
                        </button>
                    @endif
                </form>
            </div>
        </div>

    </div>

    <!-- ============================================================ -->
    <!-- 3. PRATINJAU DOKUMEN SESUAI TEMPLATE RESMI (GAMBAR KEDINASAN) -->
    <!-- ============================================================ -->
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-xs space-y-6" data-aos="fade-up">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <div class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest flex items-center gap-2">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>PRATINJAU DOKUMEN RESMI KECAMATAN</span>
                </div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight mt-1">
                    Format Standar Naskah Dinas: {{ $letter->service_type_label }}
                </h3>
            </div>
        </div>

        <!-- Sheet Paper Representation -->
        <div class="max-w-3xl mx-auto bg-white border border-slate-300 shadow-xl rounded-xl p-8 sm:p-14 text-slate-900 leading-relaxed text-sm select-none" style="font-family: 'Times New Roman', Times, serif;">
            @if($letter->service_type === 'izin_fasilitas_umum')
                <!-- Template 1: Persetujuan Penggunaan Fasilitas Umum -->
                <div class="grid grid-cols-12 items-center pb-2 mb-1">
                    <div class="col-span-2 flex justify-start">
                        <img src="{{ asset('images/logo-barru.png') }}" class="w-16 h-auto shrink-0" alt="Logo Barru">
                    </div>
                    <div class="col-span-8 text-center">
                        <div class="font-bold text-base sm:text-lg uppercase tracking-wide text-slate-900 leading-tight">
                            PEMERINTAH KABUPATEN BARRU
                        </div>
                        <div class="font-bold text-lg sm:text-xl uppercase tracking-wider text-slate-900 leading-tight mt-1">
                            KECAMATAN MALLUSETASI
                        </div>
                        <div class="text-xs sm:text-sm font-bold text-slate-900 leading-tight mt-1">
                            Jl. Sultan Hasanuddin No. 10 &nbsp;Tlp. 0427 – 2324868
                        </div>
                    </div>
                    <div class="col-span-2"></div>
                </div>

                <div class="flex items-center gap-2 mb-4">
                    <div class="flex-1" style="border-top: 3.5px solid #000; border-bottom: 1px solid #000; height: 2px;"></div>
                    <div class="text-xs font-bold whitespace-nowrap px-1 text-slate-900" style="font-family: 'Times New Roman', Times, serif;">KodePos 90753</div>
                    <div class="w-28" style="border-top: 3.5px solid #000; border-bottom: 1px solid #000; height: 2px;"></div>
                </div>

                <div class="text-right text-xs sm:text-sm mb-4">
                    Palanro, &nbsp;{{ $letter->created_at ? $letter->created_at->translatedFormat('F Y') : now()->translatedFormat('F Y') }}
                </div>

                <div class="grid grid-cols-12 gap-1 text-xs sm:text-sm mb-4">
                    <div class="col-span-2">Nomor</div>
                    <div class="col-span-1">:</div>
                    <div class="col-span-9 font-mono font-bold">{{ $letter->letter_number ?: '000.1.4 /......./Kec. Mallusetasi' }}</div>
                    <div class="col-span-2">Lampiran</div>
                    <div class="col-span-1">:</div>
                    <div class="col-span-9">-</div>
                    <div class="col-span-2">Hal</div>
                    <div class="col-span-1">:</div>
                    <div class="col-span-9 font-bold">Persetujuan Penggunaan Fasilitas Umum</div>
                </div>

                <div class="mb-4 text-xs sm:text-sm space-y-0.5 text-left">
                    <div>Yth.</div>
                    <div class="font-bold">{{ $letter->applicant_name }}</div>
                    <div>di –</div>
                    <div>Tempat</div>
                </div>

                <p class="text-justify text-xs sm:text-sm mb-3">
                    Menindaklanjuti surat permohonan Saudara Nomor : {{ $letter->reference_number ?: '....................' }} tanggal {{ $letter->reference_date ? \Carbon\Carbon::parse($letter->reference_date)->translatedFormat('d F Y') : '.......................' }} perihal Permohonan Penggunaan Fasilitas Umum dengan ini kami menyetujui penggunaan fasilitas umum berupa <strong>{{ $letter->facility_type ?: '........................' }}</strong> yang berlokasi di <strong>{{ $letter->facility_location ?: '..........' }}</strong>, untuk keperluan <strong>{{ $letter->purpose_description ?: '.....................' }}</strong> yang akan dilaksanakan pada:
                </p>

                <div class="pl-6 grid grid-cols-12 gap-1 text-xs sm:text-sm mb-3">
                    <div class="col-span-3">Hari/Tanggal</div>
                    <div class="col-span-1">:</div>
                    <div class="col-span-8 font-semibold">{{ $letter->usage_date ? \Carbon\Carbon::parse($letter->usage_date)->translatedFormat('l, d F Y') : '.....................' }}</div>
                    <div class="col-span-3">Waktu</div>
                    <div class="col-span-1">:</div>
                    <div class="col-span-8 font-semibold">{{ $letter->usage_time ? $letter->usage_time . ' WITA' : '.....................' }}</div>
                </div>

                <div class="text-xs sm:text-sm mb-1">
                    Persetujuan ini diberikan dengan ketentuan sebagai berikut:
                </div>
                <ol class="list-decimal list-outside pl-6 text-xs sm:text-sm space-y-1 mb-4 text-justify">
                    <li>Penggunaan fasilitas dilaksanakan sesuai dengan maksud dan waktu yang telah disampaikan dalam permohonan.</li>
                    <li>Pemohon bertanggung jawab atas ketertiban, kebersihan, keamanan, serta kondisi fasilitas selama dan setelah kegiatan berlangsung.</li>
                    <li>Pemohon wajib menjaga dan memelihara fasilitas yang digunakan serta bertanggung jawab atas kerusakan yang ditimbulkan akibat pelaksanaan kegiatan.</li>
                    <li>Penggunaan fasilitas tidak boleh mengganggu kegiatan kedinasan maupun kepentingan umum lainnya.</li>
                    <li>Setelah kegiatan selesai, fasilitas dikembalikan dalam keadaan bersih, tertib, dan sebagaimana mestinya.</li>
                </ol>

                <p class="text-justify text-xs sm:text-sm mb-6">
                    Demikian surat persetujuan ini diberikan untuk dipergunakan sebagaimana mestinya. Atas perhatian dan kerja sama Saudara, diucapkan terima kasih.
                </p>

                <div class="flex justify-end text-xs sm:text-sm">
                    <div class="w-64 text-left">
                        <div class="font-bold">CAMAT MALLUSETASI,</div>
                        <div class="my-3 min-h-[75px] flex items-center justify-start">
                            @if($letter->status === 'completed' && $letter->tte_hash)
                                <a href="{{ route('verify-tte', $letter->tte_hash) }}" target="_blank" title="Pindai / Klik untuk Verifikasi Tanda Tangan Elektronik (TTE)" class="p-2 border border-slate-300 rounded-lg bg-white hover:bg-slate-50 transition-all flex items-center justify-center shrink-0 shadow-xs group">
                                    <i class="fa-solid fa-qrcode text-slate-900 text-4xl group-hover:text-blue-600 transition-colors"></i>
                                </a>
                            @else
                                <div class="px-3.5 py-2.5 border border-dashed border-slate-300 rounded-xl bg-slate-50 text-[11px] text-slate-400 italic font-sans flex items-center gap-2">
                                    <i class="fa-solid fa-qrcode text-slate-400 text-base"></i>
                                    <span>[Ruang QR Code Tanda Tangan Elektronik (TTE) Camat]</span>
                                </div>
                            @endif
                        </div>
                        <div class="font-bold underline">{{ $profile->camat_name ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.' }}</div>
                        <div>Pangkat : Pembina Tk. I</div>
                        <div>NIP. {{ $profile->camat_nip ?? '198105142006041014' }}</div>
                    </div>
                </div>

            @else
                <!-- Template 2: Surat Rekomendasi Nikah -->
                <div class="grid grid-cols-12 items-center pb-2 mb-1">
                    <div class="col-span-2 flex justify-start">
                        <img src="{{ asset('images/logo-barru.png') }}" class="w-16 h-auto shrink-0" alt="Logo Barru">
                    </div>
                    <div class="col-span-8 text-center">
                        <div class="font-bold text-base sm:text-lg uppercase tracking-wide text-slate-900 font-serif leading-tight">
                            PEMERINTAH KABUPATEN BARRU
                        </div>
                        <div class="font-bold text-lg sm:text-xl uppercase tracking-wider text-slate-900 font-serif leading-tight mt-1">
                            KECAMATAN MALLUSETASI
                        </div>
                        <div class="font-bold text-sm sm:text-base uppercase tracking-widest text-slate-900 font-serif leading-tight mt-1">
                            PALANRO
                        </div>
                        <div class="text-xs sm:text-sm font-bold text-slate-900 font-serif leading-tight mt-1">
                            Jln. Sultan Hasanuddin No. 10 &nbsp;Tlp. 0427 – 2324868
                        </div>
                    </div>
                    <div class="col-span-2"></div>
                </div>

                <div class="flex items-center gap-2 mb-6">
                    <div class="flex-1" style="border-top: 3.5px solid #000; border-bottom: 1px solid #000; height: 2px;"></div>
                    <div class="text-xs font-bold whitespace-nowrap px-1 text-slate-900" style="font-family: 'Times New Roman', Times, serif;">Kode Pos 90753</div>
                    <div class="w-24" style="border-top: 3.5px solid #000; border-bottom: 1px solid #000; height: 2px;"></div>
                </div>

                <div class="text-center mb-6">
                    <div class="font-bold text-base sm:text-lg underline uppercase tracking-wide">SURAT REKOMENDASI</div>
                    <div class="text-xs sm:text-sm mt-0.5">Nomor: {{ $letter->letter_number ?: '400.8.1/     /Kec. Mallusetasi' }}</div>
                </div>

                <p class="text-justify text-xs sm:text-sm mb-4 leading-relaxed">
                    Sehubungan dengan proses pengurusan Administrasi Perkawinan kurang dari 10 (sepuluh) hari, maka saudara(i) yang tersebut namanya di bawah ini :
                </p>

                <div class="pl-4 grid grid-cols-12 gap-1 text-xs sm:text-sm mb-4 leading-relaxed">
                    <div class="col-span-4" style="letter-spacing: 2px;">N a m a</div>
                    <div class="col-span-1">:</div>
                    <div class="col-span-7 font-bold uppercase">{{ $letter->applicant_name }}</div>

                    <div class="col-span-4">Tempat Tanggal Lahir</div>
                    <div class="col-span-1">:</div>
                    <div class="col-span-7">{{ $letter->birth_place ?: '-' }}, {{ $letter->birth_date ? \Carbon\Carbon::parse($letter->birth_date)->translatedFormat('d F Y') : '-' }}</div>

                    <div class="col-span-4">Agama</div>
                    <div class="col-span-1">:</div>
                    <div class="col-span-7">{{ $letter->religion ?: 'Islam' }}</div>

                    <div class="col-span-4">Pekerjaan</div>
                    <div class="col-span-1">:</div>
                    <div class="col-span-7">{{ $letter->job ?: 'Mengurus Rumah Tangga' }}</div>

                    <div class="col-span-4">Alamat</div>
                    <div class="col-span-1">:</div>
                    <div class="col-span-7">{{ $letter->address }}{{ $letter->village ? ', ' . ($letter->village->type === 'Kelurahan' ? 'Kel. ' : 'Desa ') . $letter->village->name : '' }}, Kec. Mallusetasi, Kab. Barru</div>
                </div>

                <p class="text-justify text-xs sm:text-sm mb-3 leading-relaxed">
                    Diberikan Rekomendasi untuk melaksanakan Perkawinan / Pernikahan di {{ $letter->marriage_location ?: '.....................' }}
                </p>

                <p class="text-justify text-xs sm:text-sm mb-8 leading-relaxed">
                    Demikian Surat Rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.
                </p>

                <div class="flex justify-end text-xs sm:text-sm">
                    <div class="w-64 text-left">
                        <div class="mb-1">Palanro, &nbsp;{{ $letter->approved_at ? \Carbon\Carbon::parse($letter->approved_at)->translatedFormat('d F Y') : ($letter->created_at ? $letter->created_at->translatedFormat('d F Y') : now()->translatedFormat('d F Y')) }}</div>
                        <div class="font-bold">CAMAT MALLUSETASI,</div>
                        <div class="my-3 min-h-[75px] flex items-center justify-start">
                            @if($letter->status === 'completed' && $letter->tte_hash)
                                <a href="{{ route('verify-tte', $letter->tte_hash) }}" target="_blank" title="Pindai / Klik untuk Verifikasi Tanda Tangan Elektronik (TTE)" class="p-2 border border-slate-300 rounded-lg bg-white hover:bg-slate-50 transition-all flex items-center justify-center shrink-0 shadow-xs group">
                                    <i class="fa-solid fa-qrcode text-slate-900 text-4xl group-hover:text-blue-600 transition-colors"></i>
                                </a>
                            @else
                                <div class="px-3.5 py-2.5 border border-dashed border-slate-300 rounded-xl bg-slate-50 text-[11px] text-slate-400 italic font-sans flex items-center gap-2">
                                    <i class="fa-solid fa-qrcode text-slate-400 text-base"></i>
                                    <span>[Ruang QR Code Tanda Tangan Elektronik (TTE) Camat]</span>
                                </div>
                            @endif
                        </div>
                        <div class="font-bold underline">{{ $profile->camat_name ?? 'ANDI SANDY MULAPUTRA, S.E., M.M.' }}</div>
                        <div>Pangkat : Pembina Tk. I</div>
                        <div>NIP. {{ $profile->camat_nip ?? '198105142006041014' }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL POP-UP: OTORISASI PIN TTE CAMAT                        -->
<!-- ============================================================ -->
<div id="ttePinModal" data-teleport-body="true" class="fixed inset-0 z-[99999] w-screen h-screen hidden flex items-center justify-center p-4 bg-[#020713]/90 backdrop-blur-2xl transition-all duration-300 select-none" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; width: 100vw; height: 100vh; z-index: 99999; margin: 0;">
    <div class="relative w-full max-w-md bg-[#0B1727]/90 backdrop-blur-2xl rounded-3xl shadow-2xl border border-white/20 text-white overflow-hidden transform transition-all p-6 sm:p-7 space-y-5">
        <!-- Glare Sheen Line Atas Sesuai Estetika Berita -->
        <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-white/40 to-transparent pointer-events-none"></div>
        <!-- Modal Header -->
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3 min-w-0 flex-1">
                <div class="w-11 h-11 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center text-xl shrink-0 shadow-inner">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="text-base font-extrabold text-white leading-snug">Otorisasi Tanda Tangan Elektronik (TTE) Camat</h4>
                    <p class="text-xs text-slate-300 mt-0.5">Penerbitan Dokumen Resmi Tanda Tangan Elektronik (TTE)</p>
                </div>
            </div>
            <button type="button" onclick="closeTtePinModal()" class="shrink-0 whitespace-nowrap px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white border border-white/20 transition-all cursor-pointer inline-flex items-center gap-1.5">
                <i class="fa-solid fa-xmark"></i>
                <span>Tutup</span>
            </button>
        </div>

        <!-- Modal Body Description -->
        <div class="p-3.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 space-y-1">
            <p class="text-xs text-emerald-200 font-medium leading-relaxed">
                Surat resmi ini akan dibubuhi <strong class="text-white">QR Code Tanda Tangan Elektronik (TTE) Camat Mallusetasi</strong> beserta nilai hash SHA-256 integritas dokumen.
            </p>
            <p class="text-[11px] text-emerald-300/80">
                Silakan masukkan <strong class="text-emerald-200">6 digit PIN sandi otorisasi</strong> untuk memvalidasi dan menerbitkan naskah dinas.
            </p>
        </div>

        <!-- PIN Input Field -->
        <div class="space-y-2">
            <label for="modal_pin_input" class="block text-xs font-bold text-slate-300 uppercase tracking-wider">
                PIN Sandi Otorisasi Tanda Tangan Elektronik (TTE) (6 Digit) <span class="text-rose-400">*</span>
            </label>
            <div class="relative">
                <input type="password" 
                       id="modal_pin_input" 
                       maxlength="6" 
                       inputmode="numeric" 
                       placeholder="••••••" 
                       autocomplete="off"
                       class="block w-full px-4 py-3 bg-slate-900/90 border border-slate-700 rounded-2xl text-center text-lg font-mono font-black tracking-[0.4em] text-emerald-400 placeholder-slate-600 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-400 focus:bg-slate-900 transition-all">
                <button type="button" 
                        onclick="togglePinVisibility()" 
                        title="Tampilkan / Sembunyikan PIN"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-sm cursor-pointer">
                    <i id="pinToggleIcon" class="fa-regular fa-eye"></i>
                </button>
            </div>
            <div id="modalPinError" class="hidden text-xs text-rose-400 font-semibold flex items-center gap-1.5 mt-1">
                <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                <span id="modalPinErrorText">PIN otorisasi wajib 6 digit angka.</span>
            </div>
            <div class="flex items-center justify-end text-[11px] text-slate-400 pt-0.5">
                <a href="{{ route('admin.settings') }}" target="_blank" class="text-sky-400 hover:underline inline-flex items-center gap-1">
                    <span>Ubah PIN</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                </a>
            </div>
        </div>

        <!-- Modal Footer Buttons -->
        <div class="flex items-center gap-2.5 pt-2 border-t border-white/10">
            <button type="button" 
                    onclick="closeTtePinModal()" 
                    class="flex-1 py-3 px-4 rounded-xl border border-white/20 hover:bg-white/10 text-slate-200 font-bold text-xs transition-colors cursor-pointer">
                Batal
            </button>
            <button type="button" 
                    id="btnConfirmTtePin"
                    onclick="confirmAndSubmitTte()" 
                    class="flex-1 py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs shadow-lg shadow-emerald-950/40 transition-all flex items-center justify-center gap-2 cursor-pointer">
                <i class="fa-solid fa-stamp text-amber-300"></i>
                <span>Verifikasi & Terbitkan Tanda Tangan Elektronik (TTE)</span>
            </button>
        </div>
    </div>
</div>

<script>
function openTtePinModal() {
    const modal = document.getElementById('ttePinModal');
    const pinInput = document.getElementById('modal_pin_input');
    const pinError = document.getElementById('modalPinError');
    if (modal) {
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        modal.classList.remove('hidden');
        if (pinError) pinError.classList.add('hidden');
        if (pinInput) {
            pinInput.value = '';
            pinInput.classList.remove('ring-2', 'ring-rose-500', 'border-rose-500');
            setTimeout(() => pinInput.focus(), 100);
        }
    }
}

function closeTtePinModal() {
    const modal = document.getElementById('ttePinModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function togglePinVisibility() {
    const pinInput = document.getElementById('modal_pin_input');
    const icon = document.getElementById('pinToggleIcon');
    if (!pinInput || !icon) return;
    if (pinInput.type === 'password') {
        pinInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        pinInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function confirmAndSubmitTte() {
    const pinInput = document.getElementById('modal_pin_input');
    const pinError = document.getElementById('modalPinError');
    const pinErrorText = document.getElementById('modalPinErrorText');
    const form = document.getElementById('letterActionForm');
    const confirmBtn = document.getElementById('btnConfirmTtePin');
    const hiddenPin = document.getElementById('tte_pin_hidden');

    if (!pinInput || !form) return;

    const val = pinInput.value.trim();
    if (!val || val.length < 6) {
        if (pinError && pinErrorText) {
            pinErrorText.textContent = 'Mohon masukkan 6 digit PIN sandi otorisasi Tanda Tangan Elektronik (TTE) Camat.';
            pinError.classList.remove('hidden');
        }
        pinInput.focus();
        pinInput.classList.add('ring-2', 'ring-rose-500', 'border-rose-500');
        return;
    }

    if (hiddenPin) {
        hiddenPin.value = val;
    } else {
        const inp = document.createElement('input');
        inp.type = 'hidden';
        inp.name = 'tte_pin';
        inp.value = val;
        form.appendChild(inp);
    }

    // Pastikan status disetel ke completed
    const statusSelect = document.getElementById('status');
    if (statusSelect) {
        statusSelect.value = 'completed';
    }

    form.action = "{{ route('admin.letters.approve', $letter->id ?? 1) }}";
    form.method = "POST";

    if (confirmBtn) {
        confirmBtn.disabled = true;
        confirmBtn.classList.add('opacity-75', 'cursor-not-allowed');
        confirmBtn.innerHTML = '<svg class="animate-spin h-4 w-4 text-white inline-block mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Memverifikasi PIN & Tanda Tangan Elektronik (TTE)...</span>';
    }

    if (typeof window.showLoadingScreen === 'function') {
        window.showLoadingScreen('Menerbitkan Surat Resmi & Tanda Tangan Elektronik (TTE)', 'Sedang memvalidasi PIN Otorisasi Tanda Tangan Elektronik (TTE) Camat dan membubuhkan QR Code resmi...');
    }

    form.submit();
}

// Support tombol Enter di input modal PIN dan tombol Escape untuk tutup pop-up
document.addEventListener('keydown', function(e) {
    const modal = document.getElementById('ttePinModal');
    if (!modal || modal.classList.contains('hidden')) return;

    if (e.key === 'Escape') {
        closeTtePinModal();
    } else if (e.key === 'Enter') {
        const pinInput = document.getElementById('modal_pin_input');
        if (document.activeElement === pinInput) {
            e.preventDefault();
            confirmAndSubmitTte();
        }
    }
});

// Tutup pop-up jika backdrop di luar modal diklik
document.addEventListener('click', function(e) {
    const modal = document.getElementById('ttePinModal');
    if (modal && !modal.classList.contains('hidden') && e.target === modal) {
        closeTtePinModal();
    }
});
</script>
@endsection
