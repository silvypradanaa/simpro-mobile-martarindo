<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Absensi Tanda Tangan Terima Upah</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        html, body { margin: 0; padding: 0; }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.4;
            color: #000;
            padding: 55mm 30mm 25mm 30mm;
        }

        /* ===== KOP SURAT ===== */
        .kop-header {
            position: fixed;
            top: 10mm;
            left: 30mm;
            width: 150mm;
            text-align: center;
        }
        .kop-header img { width: 100%; max-height: 35mm; }
        .kop-line { border-bottom: 1.5pt solid #000; margin-top: 1mm; }

        /* ===== JUDUL ===== */
        h1.doc-title {
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            text-decoration: underline;
            margin: 0 0 6mm 0;
        }

        /* ===== INFO TABLE (no border) ===== */
        table.info {
            width: 150mm;
            max-width: 150mm;
            border-collapse: collapse;
            margin-bottom: 4mm;
            table-layout: fixed;
        }
        table.info td {
            border: none;
            padding: 1.2mm 2mm;
            vertical-align: top;
            font-size: 12pt;
        }
        table.info td:first-child { width: 50mm; }
        table.info td:nth-child(2) { width: 5mm; text-align: center; }

        /* ===== TABEL DATA — WORD STYLE (ALL BORDERS) ===== */
        table.data {
            width: 150mm;
            max-width: 150mm;
            border-collapse: collapse;
            margin: 3mm 0;
            table-layout: fixed;
            font-size: 11pt;
        }
        table.data th, table.data td {
            border: 0.75pt solid #000;
            padding: 4pt 5pt;
            vertical-align: middle;
            text-align: left;
        }
        table.data th {
            font-weight: bold;
            text-align: center;
        }
        table.data tbody td {
            height: 9mm;
        }

        /* ===== TTD ===== */
        .signature-section {
            margin-top: 8mm;
            page-break-inside: avoid;
        }
        .sig-table {
            width: 150mm;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .sig-table td {
            width: 75mm;
            border: none;
            text-align: center;
            vertical-align: top;
            padding: 0 5mm;
        }
        .sig-place { margin-bottom: 2mm; }
        .sig-role  { font-weight: bold; margin-bottom: 20mm; }
        .sig-name  { font-weight: bold; text-decoration: underline; }

        .text-center { text-align: center; }
        .text-right  { text-align: right; }
        .bold        { font-weight: bold; }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    <div class="kop-header">
        <img src="{{ public_path('images/kop-surat.jpg') }}" alt="Kop Surat">
        <div class="kop-line"></div>
    </div>

    {{-- JUDUL --}}
    <h1 class="doc-title">Absensi / Tanda Tangan Terima Upah</h1>

    {{-- ISIAN INFO --}}
    <table class="info">
        <tr>
            <td>Nama Pekerjaan</td>
            <td>:</td>
            <td>{{ $fundRequest->project->project_name }}</td>
        </tr>
        <tr>
            <td>Instansi</td>
            <td>:</td>
            <td>{{ $fundRequest->project->client_agency }}</td>
        </tr>
        <tr>
            <td>Hari / Tanggal</td>
            <td>:</td>
            <td>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</td>
        </tr>
        <tr>
            <td>Penyerah Upah</td>
            <td>:</td>
            <td>{{ $fundRequest->requester->name }}</td>
        </tr>
        <tr>
            <td>Total Upah</td>
            <td>:</td>
            <td><strong>Rp {{ number_format($fundRequest->amount, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    {{-- TABEL TTD --}}
    <table class="data">
        <thead>
            <tr>
                <th style="width: 8%">No</th>
                <th style="width: 30%">Nama Pekerja</th>
                <th style="width: 22%">Keterangan</th>
                <th style="width: 20%">Upah (Rp)</th>
                <th style="width: 20%">Tanda Tangan</th>
            </tr>
        </thead>
        <tbody>
            @for($i = 1; $i <= 12; $i++)
            <tr>
                <td class="text-center">{{ $i }}.</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            @endfor
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="signature-section">
        <table class="sig-table">
            <tr>
                <td>
                    <div class="sig-place">Martapura, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</div>
                    <div class="sig-role">Mengetahui,<br>Admin / Direktur</div>
                    <div class="sig-name">( .......................... )</div>
                </td>
                <td>
                    <div class="sig-place">Martapura, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</div>
                    <div class="sig-role">Penyerah Upah,<br>Mandor</div>
                    <div class="sig-name">{{ $fundRequest->requester->name }}</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>