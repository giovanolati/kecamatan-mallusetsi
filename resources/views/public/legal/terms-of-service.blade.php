@extends('layouts.public')

@section('title', 'Syarat & Ketentuan Layanan - Portal Resmi Kecamatan Mallusetasi')
@section('meta_description', 'Syarat dan ketentuan penggunaan Portal Pelayanan Digital Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan.')

@section('content')
<section class="relative w-full overflow-hidden bg-[#030D1B] pt-10 sm:pt-14 pb-16 sm:pb-20">
    <div class="absolute inset-0 z-0 bg-gradient-to-r from-[#030D1B] via-[#071D3E] to-[#030D1B]"></div>
    <div class="relative z-20 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="backdrop-blur-2xl bg-white/[0.06] border border-white/20 rounded-3xl p-6 sm:p-10 text-white shadow-2xl">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 text-[11px] font-bold text-sky-300 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">BERANDA</a>
                <span class="text-white/40">/</span>
                <span>SYARAT &amp; KETENTUAN</span>
            </div>
            <h1 class="text-2xl sm:text-4xl font-black tracking-tight">Syarat &amp; Ketentuan Layanan</h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-2 max-w-2xl leading-relaxed">
                Ketentuan penggunaan portal layanan administrasi dan informasi publik Pemerintah Kecamatan Mallusetasi.
            </p>
        </div>
    </div>
    <div class="absolute bottom-0 inset-x-0 h-16 bg-gradient-to-t from-[#F8FAFC] to-transparent pointer-events-none z-10"></div>
</section>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <div class="bg-white border border-slate-200/90 rounded-3xl p-6 sm:p-10 shadow-xs space-y-6 text-slate-700 text-xs sm:text-sm leading-relaxed">
        <div class="text-xs text-slate-400 font-semibold">
            Terakhir diperbarui: {{ now()->translatedFormat('d F Y') }}
        </div>

        <div class="space-y-2">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">1. Ketentuan Umum</h2>
            <p>
                Dengan mengakses dan menggunakan Portal Resmi Pelayanan Kecamatan Mallusetasi (<code>kecamatan-mallusetasi.web.id</code>), Anda menyetujui untuk menggunakan layanan ini secara bertanggung jawab serta mematuhi peraturan perundang-undangan yang berlaku di Negara Kesatuan Republik Indonesia.
            </p>
        </div>

        <div class="space-y-2">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">2. Kebenaran Data &amp; Dokumen</h2>
            <p>
                Setiap pemohon surat maupun pelapor pengaduan wajib mengisi data identitas yang benar, akurat, dan sah sesuai dokumen kependudukan (KTP/KK). Pemerintah Kecamatan Mallusetasi berhak menolak permohonan atau mencabut validasi akun apabila ditemukan pemalsuan data atau dokumen.
            </p>
        </div>

        <div class="space-y-2">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">3. Tanda Tangan Elektronik (TTE) &amp; Penyimpanan Google Drive</h2>
            <p>
                Dokumen surat resmi yang diterbitkan melalui portal ini dilengkapi QR Code verifikasi Tanda Tangan Elektronik (TTE) yang dapat diperiksa keasliannya pada halaman verifikasi resmi. Jika pengguna menghubungkan akun Google Drive, sistem akan mengunggah salinan dokumen TTE ke folder khusus di Google Drive pengguna sesuai izin yang diberikan.
            </p>
        </div>

        <div class="space-y-2">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">4. Larangan Penyalahgunaan</h2>
            <p>
                Pengguna dilarang mengirimkan pengaduan palsu, spam, konten melanggar hukum, atau melakukan upaya peretasan terhadap sistem portal pelayanan Kecamatan Mallusetasi.
            </p>
        </div>

        <div class="space-y-2">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">5. Hubungi Kami</h2>
            <p>
                Pertanyaan mengenai syarat dan ketentuan layanan dapat disampaikan ke Kantor Kecamatan Mallusetasi, Palanro, Kabupaten Barru, Sulawesi Selatan melalui email
                <a href="mailto:{{ $sharedProfile->email_kantor ?? 'kecmaltas@gmail.com' }}" class="text-blue-600 font-semibold hover:underline">{{ $sharedProfile->email_kantor ?? 'kecmaltas@gmail.com' }}</a>.
            </p>
        </div>
    </div>
</div>
@endsection
