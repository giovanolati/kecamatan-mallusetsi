<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $letter->service_type_label }} - {{ $letter->tracking_code }}</title>
    <style>
        @page {
            margin: 1.5cm 2cm 1.5cm 2cm;
            size: a4 portrait;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.45;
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
            margin-bottom: 24px;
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
            font-size: 10pt;
            font-family: 'Times New Roman', serif;
            font-weight: bold;
            white-space: nowrap;
            padding: 0 6px;
            line-height: 1;
            color: #000;
        }
        .divider-right-cell {
            width: 110px;
        }
        .title-section {
            text-align: center;
            margin-bottom: 24px;
        }
        .title-main {
            font-size: 13.5pt;
            font-weight: bold;
            text-decoration: underline;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 0;
        }
        .title-nomor {
            font-size: 11pt;
            margin-top: 4px;
        }
        .body-intro {
            text-align: justify;
            line-height: 1.5;
            margin: 0 0 16px 0;
            font-size: 11pt;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            font-size: 11pt;
            line-height: 1.6;
        }
        .data-table td {
            vertical-align: top;
            padding: 2px 0;
        }
        .label-cell {
            width: 180px;
        }
        .colon-cell {
            width: 15px;
        }
        .body-closing {
            text-align: justify;
            line-height: 1.5;
            margin: 0 0 30px 0;
            font-size: 11pt;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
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
        .sig-date {
            margin-bottom: 4px;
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

    <!-- KOP SURAT RESMI (PRESISI 100%) -->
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

    <!-- GARIS PEMISAH GANDA -->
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

    <div class="title-section">
        <div class="title-main">SURAT KETERANGAN LEGALISASI</div>
        <div class="title-nomor" style="white-space: pre-wrap;">Nomor: {{ $letter->letter_number ?: '000.1.4/       /Kec. Mallusetasi' }}</div>
    </div>

    <p class="body-intro">
        Yang bertanda tangan di bawah ini, Camat Mallusetasi Kabupaten Barru, dengan ini menerangkan bahwa:
    </p>

    <table class="data-table">
        <tr>
            <td class="label-cell" style="letter-spacing: 2px;">N a m a</td>
            <td class="colon-cell">:</td>
            <td style="font-weight: bold;">{{ strtoupper($letter->applicant_name) }}</td>
        </tr>
        <tr>
            <td class="label-cell">NIK</td>
            <td class="colon-cell">:</td>
            <td>{{ $letter->nik ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label-cell">Tempat Tanggal Lahir</td>
            <td class="colon-cell">:</td>
            <td>{{ $letter->birth_place ?: '-' }}, {{ $formattedBirthDate }}</td>
        </tr>
        <tr>
            <td class="label-cell">Alamat</td>
            <td class="colon-cell">:</td>
            <td>{{ $fullAddress }}</td>
        </tr>
        <tr>
            <td class="label-cell">Keperluan Dokumen</td>
            <td class="colon-cell">:</td>
            <td>{{ $letter->sub_type_note ?: 'Legalisasi Dokumen Resmi Pelayanan Kecamatan' }}</td>
        </tr>
    </table>

    <p class="body-closing">
        Telah diperiksa dan diverifikasi secara administratif berdasarkan arsip dan dokumen kependudukan yang sah. Demikian surat keterangan legalisasi ini dibuat untuk dipergunakan sebagaimana mestinya.
    </p>

    <!-- TANDA TANGAN CAMAT DENGAN QR CODE TTE SAH (SCAN UNTUK DETAIL TTE) -->
    <table class="signature-table">
        <tr>
            <td style="width: 48%;"></td>
            <td style="width: 52%;">
                <div class="signature-box">
                    <div class="sig-date">Palanro, &nbsp;{{ $printedAtDate ?? now()->translatedFormat('d F Y') }}</div>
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
