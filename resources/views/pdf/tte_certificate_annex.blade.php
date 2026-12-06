<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lembar Pengesahan Tanda Tangan Elektronik (TTE) - {{ $tteId }}</title>
    <style>
        @page {
            margin: 1.2cm 2cm 1.2cm 2cm;
            size: a4 portrait;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #0f172a;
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
        .instansi-wilayah {
            font-size: 12pt;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin: 2px 0 0 0;
            color: #000;
        }
        .instansi-alamat {
            font-size: 10.5pt;
            font-weight: normal;
            margin: 3px 0 0 0;
            color: #000;
        }
        .divider-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            margin-bottom: 20px;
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
        .title-section {
            text-align: center;
            margin-bottom: 22px;
        }
        .title-main {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: underline;
        }
        .title-sub {
            font-size: 10pt;
            margin-top: 4px;
            color: #334155;
            font-style: italic;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5pt;
            margin-bottom: 22px;
        }
        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        .label-cell {
            width: 175px;
            color: #475569;
        }
        .colon-cell {
            width: 15px;
            text-align: center;
            color: #475569;
        }
        .val-cell {
            font-weight: bold;
            color: #000;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11pt;
            margin-top: 10px;
            margin-bottom: 25px;
        }
        .signature-table td {
            vertical-align: top;
        }
        .signature-box {
            width: 270px;
            text-align: left;
            margin-left: auto;
        }
        .sig-date {
            margin-bottom: 4px;
        }
        .camat-title {
            font-weight: bold;
            margin-bottom: 4px;
        }
        .qr-wrapper {
            margin: 6px 0;
            min-height: 85px;
        }
        .qr-img {
            width: 85px;
            height: 85px;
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
        .legal-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 10px 14px;
            font-size: 9pt;
            color: #334155;
            line-height: 1.4;
        }
    </style>
</head>
<body>

    <!-- KOP RESMI PEMERINTAH KABUPATEN BARRU -->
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
                <div class="instansi-wilayah">PALANRO</div>
                <div class="instansi-alamat">Jln. Sultan Hasanuddin No. 10 &nbsp;Tlp. 0427 – 2324868</div>
            </td>
            <td class="spacer-cell"></td>
        </tr>
    </table>

    <!-- GARIS PEMISAH GANDA -->
    <table class="divider-table">
        <tr>
            <td>
                <div class="double-line-bar"></div>
            </td>
            <td class="divider-text">Kode Pos 90753</td>
            <td class="divider-right-cell">
                <div class="double-line-bar"></div>
            </td>
        </tr>
    </table>

    <!-- JUDUL LEMBAR PENGESAHAN TTE -->
    <div class="title-section">
        <div class="title-main">LEMBAR PENGESAHAN TANDA TANGAN ELEKTRONIK</div>
        <div class="title-sub">Tata Naskah Dinas Elektronik Resmi</div>
    </div>

    <!-- RINCIAN IDENTITAS DOKUMEN -->
    <table class="info-table">
        <tr>
            <td class="label-cell">Nomor Surat Resmi</td>
            <td class="colon-cell">:</td>
            <td class="val-cell" style="font-family: monospace; white-space: pre-wrap;">{{ $letterNumber }}</td>
        </tr>
        <tr>
            <td class="label-cell">Perihal / Judul Dokumen</td>
            <td class="colon-cell">:</td>
            <td class="val-cell">{{ $letterTitle }}</td>
        </tr>
        @if(!empty($applicantName))
        <tr>
            <td class="label-cell">Pemohon / Pihak Terkait</td>
            <td class="colon-cell">:</td>
            <td class="val-cell">{{ $applicantName }}</td>
        </tr>
        @endif
        <tr>
            <td class="label-cell">ID Tanda Tangan Elektronik</td>
            <td class="colon-cell">:</td>
            <td class="val-cell" style="font-family: monospace; color: #1e40af;">{{ $tteId }}</td>
        </tr>
        <tr>
            <td class="label-cell">Waktu Penandatanganan</td>
            <td class="colon-cell">:</td>
            <td class="val-cell">{{ $signedAt }}</td>
        </tr>
        <tr>
            <td class="label-cell">Nama Dokumen Asli</td>
            <td class="colon-cell">:</td>
            <td class="val-cell" style="font-family: monospace; font-size: 9.5pt;">{{ $originalFileName ?? ($tteId . '.pdf') }}</td>
        </tr>
    </table>

    <p style="text-align: justify; line-height: 1.45; margin-bottom: 20px; font-size: 10.5pt;">
        Naskah dinas ini telah diverifikasi kelengkapan dan keabsahannya secara administratif pada sistem persuratan resmi Kecamatan Mallusetasi. Tanda Tangan Elektronik (TTE) dibubuhkan secara sah oleh Pejabat yang berwenang:
    </p>

    <!-- TANDA TANGAN CAMAT DENGAN QR CODE (SCAN UNTUK DETAIL) -->
    <table class="signature-table">
        <tr>
            <td style="width: 48%;"></td>
            <td style="width: 52%;">
                <div class="signature-box">
                    <div class="sig-date">Palanro, &nbsp;{{ $signedAtDate }}</div>
                    <div class="camat-title">CAMAT MALLUSETASI,</div>
                    <div class="qr-wrapper">
                        @if(!empty($qrCode))
                            <img src="{{ $qrCode }}" class="qr-img" alt="Tanda Tangan Elektronik (TTE) QR Code Camat">
                        @endif
                    </div>
                    <div class="camat-name">{{ $signerName }}</div>
                    <div class="camat-rank">Pembina Tk. I</div>
                    <div class="camat-nip">NIP. {{ $signerNip }}</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- KOTAK KETENTUAN HUKUM UU ITE -->
    <div class="legal-box">
        <strong style="color: #0f172a;">Catatan Keabsahan Hukum:</strong>
        <p style="margin: 3px 0 0 0; text-align: justify;">
            Dokumen ini telah ditandatangani secara elektronik dan tersimpan secara sah pada sistem naskah dinas Pemerintah Kecamatan Mallusetasi, Kabupaten Barru sesuai dengan UU ITE No. 11 Tahun 2008 dan PP No. 71 Tahun 2019. Keabsahan tanda tangan dapat diverifikasi kapan saja dengan memindai QR Code di atas menggunakan kamera smartphone atau melalui portal resmi Kecamatan Mallusetasi.
        </p>
    </div>

</body>
</html>
