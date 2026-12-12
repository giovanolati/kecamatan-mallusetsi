@extends('layouts.public')

@section('title', 'Kebijakan Privasi - Portal Resmi Kecamatan Mallusetasi')
@section('meta_description', 'Kebijakan privasi dan perlindungan data pengguna Portal Pelayanan Digital Kecamatan Mallusetasi, Kabupaten Barru, termasuk penggunaan Google Sign-In dan Google Drive API.')

@section('content')
<section class="relative w-full overflow-hidden bg-[#030D1B] pt-10 sm:pt-14 pb-16 sm:pb-20">
    <div class="absolute inset-0 z-0 bg-gradient-to-r from-[#030D1B] via-[#071D3E] to-[#030D1B]"></div>
    <div class="relative z-20 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="backdrop-blur-2xl bg-white/[0.06] border border-white/20 rounded-3xl p-6 sm:p-10 text-white shadow-2xl">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 text-[11px] font-bold text-sky-300 mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">BERANDA</a>
                <span class="text-white/40">/</span>
                <span>KEBIJAKAN PRIVASI</span>
            </div>
            <h1 class="text-2xl sm:text-4xl font-black tracking-tight">Kebijakan Privasi</h1>
            <p class="text-slate-300 text-xs sm:text-sm mt-2 max-w-2xl leading-relaxed">
                Portal Pelayanan Publik Digital Pemerintah Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan.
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
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">1. Informasi yang Kami Kumpulkan</h2>
            <p>
                Portal Resmi Pelayanan Kecamatan Mallusetasi mengumpulkan data identitas dan kontak yang Anda berikan secara sukarela saat mendaftar akun warga, mengajukan permohonan surat administrasi, atau menyampaikan pengaduan masyarakat (seperti Nama Lengkap, NIK, Alamat Email, Nomor WhatsApp, alamat domisili, dan dokumen persyaratan pendukung).
            </p>
        </div>

        <div class="space-y-2">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">2. Penggunaan Akun Google &amp; Google Drive API</h2>
            <p>
                Apabila Anda memilih masuk menggunakan <strong>Google Sign-In</strong> atau menghubungkan akun <strong>Google Drive</strong> pada halaman Profil Pribadi:
            </p>
            <ul class="list-disc list-inside space-y-1.5 pl-1">
                <li><strong>Google Sign-In:</strong> Kami hanya mengakses alamat email, nama profil, dan foto profil dasar untuk autentikasi akun portal.</li>
                <li><strong>Google Drive (Scope <code>drive.file</code>):</strong> Aplikasi hanya meminta izin untuk membuat folder khusus (<em>Surat TTE Kecamatan Mallusetasi</em>) dan mengunggah salinan dokumen PDF surat resmi yang telah ditandatangani secara elektronik (TTE) oleh Camat atas permohonan Anda sendiri.</li>
                <li>Portal <strong>tidak membaca, mengubah, atau menghapus</strong> file pribadi lain yang tersimpan di Google Drive Anda.</li>
                <li>Anda dapat memutuskan penghubungan Google Drive kapan saja melalui menu <strong>Akun → Profil Pribadi</strong>.</li>
            </ul>
        </div>

        <div class="space-y-2">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">3. Tujuan Penggunaan Data</h2>
            <p>
                Seluruh data digunakan semata-mata untuk memproses pelayanan administrasi kependudukan dan persuratan Kecamatan Mallusetasi, verifikasi keabsahan Tanda Tangan Elektronik (TTE), penanganan pengaduan warga, serta pengiriman notifikasi status layanan melalui portal, email, dan WhatsApp resmi kecamatan.
            </p>
        </div>

        <div class="space-y-2">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">4. Keamanan &amp; Penyimpanan Data</h2>
            <p>
                Token akses Google Drive, kata sandi, serta kredensial sensitif disimpan dalam bentuk terenkripsi pada server aplikasi. Kami tidak pernah menjual, menyewakan, atau membagikan data pribadi warga kepada pihak ketiga untuk kepentingan komersial maupun periklanan.
            </p>
        </div>

        <div class="space-y-2">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">5. Kontak Resmi</h2>
            <p>
                Apabila Anda memiliki pertanyaan terkait kebijakan privasi atau ingin meminta penghapusan data akun, silakan hubungi Kantor Kecamatan Mallusetasi melalui email
                <a href="mailto:{{ $sharedProfile->email_kantor ?? 'kecmaltas@gmail.com' }}" class="text-blue-600 font-semibold hover:underline">{{ $sharedProfile->email_kantor ?? 'kecmaltas@gmail.com' }}</a>
                atau telepon <strong>{{ $sharedProfile->telepon_kantor ?? '082398380748' }}</strong>.
            </p>
        </div>
    </div>
</div>
@endsection
