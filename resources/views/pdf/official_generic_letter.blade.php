<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $letterTitle }} - {{ $tteId }}</title>
    <style>
        @page {
            margin: 1.2cm 2cm 1.2cm 2cm;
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
            margin-bottom: 20px;
        }
        .title-main {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .title-nomor {
            font-size: 11pt;
            margin-top: 2px;
            font-family: monospace;
        }
        .body-text {
            text-align: justify;
            line-height: 1.5;
            margin-bottom: 25px;
            white-space: pre-line;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11pt;
            margin-top: 15px;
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

    <!-- JUDUL NASKAH DINAS -->
    <div class="title-section">
        <div class="title-main">{{ $letterTitle }}</div>
        <div class="title-nomor" style="white-space: pre-wrap;">Nomor: {{ $letterNumber }}</div>
    </div>

    <!-- ISI SURAT DINAS -->
    <div class="body-text">
        {{ $letterContent }}
    </div>

    <!-- TANDA TANGAN CAMAT DENGAN QR CODE TTE SAH -->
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

</body>
</html>
