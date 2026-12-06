<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $letter->service_type_label }} - {{ $letter->tracking_code }}</title>
    <style>
        @page {
            margin: 1.2cm 2cm 1.2cm 2cm;
            size: a4 portrait;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo-cell {
            width: 85px;
            text-align: left;
            padding: 0;
        }
        .logo-img {
            width: 78px;
            height: auto;
            display: block;
        }
        .text-cell {
            text-align: center;
            padding: 0 5px;
        }
        .spacer-cell {
            width: 85px;
            padding: 0;
        }
        .instansi-1 {
            font-size: 14pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 0;
            line-height: 1.25;
            color: #000;
        }
        .instansi-2 {
            font-size: 17pt;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin: 2px 0 0 0;
            line-height: 1.25;
            color: #000;
        }
        .instansi-alamat {
            font-size: 11pt;
            font-weight: bold;
            margin: 4px 0 0 0;
            line-height: 1.2;
            color: #000;
        }
        .divider-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            margin-bottom: 18px;
        }
        .divider-table td {
            padding: 0;
            vertical-align: middle;
        }
        .double-line-bar {
            border-top: 3.5px solid #000;
            border-bottom: 1px solid #000;
            height: 2px;
        }
        .divider-text {
            width: 105px;
            text-align: center;
            font-size: 9.5pt;
            font-family: 'Times New Roman', serif;
            font-weight: bold;
            white-space: nowrap;
            padding: 0 6px;
            line-height: 1;
            color: #000;
        }
        .divider-right-cell {
            width: 120px;
        }
        .date-section {
            text-align: right;
            margin-bottom: 12px;
            font-size: 11pt;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 11pt;
        }
        .meta-table td {
            vertical-align: top;
            padding: 1px 0;
        }
        .recipient-section {
            margin-bottom: 16px;
            font-size: 11pt;
            line-height: 1.35;
            text-align: left;
        }
        .recipient-section div {
            margin: 0;
            padding: 0;
            text-align: left;
        }
        .body-text {
            text-align: justify;
            line-height: 1.45;
            margin: 0 0 10px 0;
            font-size: 11pt;
        }
        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            margin: 4px 0 12px 20px;
            font-size: 11pt;
        }
        .schedule-table td {
            vertical-align: top;
            padding: 2px 0;
        }
        .terms-intro {
            margin: 0 0 6px 0;
            font-size: 11pt;
        }
        .terms-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 11pt;
            line-height: 1.35;
        }
        .terms-table td {
            vertical-align: top;
            padding: 1px 0;
        }
        .terms-num {
            width: 25px;
            text-align: left;
        }
        .terms-desc {
            text-align: justify;
        }
        .closing-text {
            text-align: justify;
            line-height: 1.4;
            margin: 0 0 16px 0;
            font-size: 11pt;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 11pt;
        }
        .signature-table td {
            vertical-align: top;
        }
        .signature-box {
            width: 270px;
            text-align: left;
            margin-left: auto;
        }
        .camat-title {
            font-weight: bold;
            margin-bottom: 4px;
        }
        .qr-wrapper {
            margin: 6px 0;
            min-height: 80px;
        }
        .qr-img {
            width: 80px;
            height: 80px;
            display: block;
        }
        .camat-name {
            font-weight: bold;
            margin-top: 4px;
        }
        .camat-rank {
            margin-top: 1px;
        }
        .camat-nip {
            margin-top: 1px;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI KECAMATAN MALLUSETASI (PRESISI 100% SESUAI TEMPLATE) -->
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                @if(!empty($logoBase64))
                    <img src="{{ $logoBase64 }}" class="logo-img" alt="Logo Barru">
                @else
                    <img src="{{ public_path('images/logo-barru.png') }}" class="logo-img" alt="Logo Barru">
                @endif
            </td>
            <td class="text-cell">
                <div class="instansi-1">PEMERINTAH KABUPATEN BARRU</div>
                <div class="instansi-2">KECAMATAN MALLUSETASI</div>
                <div class="instansi-alamat">Jl. Sultan Hasanuddin No. 10 &nbsp;Tlp. 0427 – 2324868</div>
            </td>
            <td class="spacer-cell"></td>
        </tr>
    </table>

    <!-- GARIS PEMISAH GANDA (GARIS BESAR & GARIS KECIL) DENGAN KODEPOS 90753 -->
    <table class="divider-table">
        <tr>
            <td>
                <div class="double-line-bar"></div>
            </td>
            <td class="divider-text">KodePos 90753</td>
            <td class="divider-right-cell">
                <div class="double-line-bar"></div>
            </td>
        </tr>
    </table>

    <!-- TANGGAL SURAT DI ATAS SEBELAH KANAN -->
    <div class="date-section">
        Palanro, &nbsp;&nbsp;&nbsp;&nbsp;{{ $printedDateMonthYear ?? now()->translatedFormat('F Y') }}
    </div>

    <!-- METADATA PERSURATAN -->
    <table class="meta-table">
        <tr>
            <td style="width: 75px;">Nomor</td>
            <td style="width: 15px;">:</td>
            <td style="white-space: pre-wrap;">{{ $letter->letter_number ?: '000.1.4/       /Kec. Mallusetasi' }}</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>-</td>
        </tr>
        <tr>
            <td>Hal</td>
            <td>:</td>
            <td style="font-weight: bold;">Persetujuan Penggunaan Fasilitas Umum</td>
        </tr>
    </table>

    <!-- TUJUAN SURAT (RATA KIRI SESUAI CONTOH FOTO) -->
    <div class="recipient-section">
        <div>Yth.</div>
        <div>{{ $letter->applicant_name ?: '............................' }}</div>
        <div>di –</div>
        <div>Tempat</div>
    </div>

    <!-- PARAGRAF PEMBUKA -->
    <p class="body-text">
        Menindaklanjuti surat permohonan Saudara Nomor : {{ $referenceNumber ?: '....................' }} tanggal {{ $referenceDate ?: '.......................' }} perihal Permohonan Penggunaan Fasilitas Umum dengan ini kami menyetujui penggunaan fasilitas umum berupa {{ $letter->facility_type ?: '........................' }} yang berlokasi di {{ $letter->facility_location ?: '..........' }}, untuk keperluan {{ $letter->purpose_description ?: '.....................' }} yang akan dilaksanakan pada:
    </p>

    <!-- JADWAL PELAKSANAAN -->
    <table class="schedule-table">
        <tr>
            <td style="width: 110px;">Hari/Tanggal</td>
            <td style="width: 15px;">:</td>
            <td>{{ $formattedUsageDate ?: ($letter->usage_date ?: '.....................') }}</td>
        </tr>
        <tr>
            <td>Waktu</td>
            <td>:</td>
            <td>{{ $letter->usage_time ? ($letter->usage_time . (str_contains($letter->usage_time, 'WITA') ? '' : ' WITA')) : '.....................' }}</td>
        </tr>
    </table>

    <!-- 5 POIN KETENTUAN BAKU SESUAI TEMPLATE -->
    <div class="terms-intro">
        Persetujuan ini diberikan dengan ketentuan sebagai berikut:
    </div>
    <table class="terms-table">
        <tr>
            <td class="terms-num">1.</td>
            <td class="terms-desc">Penggunaan fasilitas dilaksanakan sesuai dengan maksud dan waktu yang telah disampaikan dalam permohonan.</td>
        </tr>
        <tr>
            <td class="terms-num">2.</td>
            <td class="terms-desc">Pemohon bertanggung jawab atas ketertiban, kebersihan, keamanan, serta kondisi fasilitas selama dan setelah kegiatan berlangsung.</td>
        </tr>
        <tr>
            <td class="terms-num">3.</td>
            <td class="terms-desc">Pemohon wajib menjaga dan memelihara fasilitas yang digunakan serta bertanggung jawab atas kerusakan yang ditimbulkan akibat pelaksanaan kegiatan.</td>
        </tr>
        <tr>
            <td class="terms-num">4.</td>
            <td class="terms-desc">Penggunaan fasilitas tidak boleh mengganggu kegiatan kedinasan maupun kepentingan umum lainnya.</td>
        </tr>
        <tr>
            <td class="terms-num">5.</td>
            <td class="terms-desc">Setelah kegiatan selesai, fasilitas dikembalikan dalam keadaan bersih, tertib, dan sebagaimana mestinya.</td>
        </tr>
    </table>

    <!-- PARAGRAF PENUTUP -->
    <p class="closing-text">
        Demikian surat persetujuan ini diberikan untuk dipergunakan sebagaimana mestinya. Atas perhatian dan kerja sama Saudara, diucapkan terima kasih.
    </p>

    <!-- TANDA TANGAN CAMAT MALLUSETASI DENGAN QR CODE TTE SAH (SCAN UNTUK DETAIL TTE) -->
    <table class="signature-table">
        <tr>
            <td style="width: 48%;"></td>
            <td style="width: 52%;">
                <div class="signature-box">
                    <div class="camat-title">CAMAT MALLUSETASI,</div>
                    <div class="qr-wrapper">
                        @if(!empty($qrCode))
                            <img src="{{ $qrCode }}" class="qr-img" alt="Tanda Tangan Elektronik (TTE) QR Code Camat">
                        @else
                            <div style="height: 80px;"></div>
                        @endif
                    </div>
                    <div class="camat-name">{{ $camatName ?? 'Cakke, S.Kom' }}</div>
                    <div class="camat-rank">Pangkat : {{ $camatPangkat ?? 'Pembina Tk. I' }}</div>
                    <div class="camat-nip">NIP. {{ $camatNip ?? '198105142006041014' }}</div>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
