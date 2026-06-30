<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Laporan' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        html, body { margin: 0; padding: 0; }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.15;
            color: #000;
            text-align: justify;
            padding: 50mm 30mm 30mm 30mm;
        }

        /* ===== KOP ===== */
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
            margin: 0 0 3mm 0;
        }
        .doc-subtitle { font-size: 12pt; text-align: center; margin-bottom: 8mm; }

        /* ===== SUB JUDUL ===== */
        h2.sub-title, h3.sub-title {
            font-size: 12pt;
            font-weight: bold;
            text-align: left;
            text-transform: uppercase;
            margin: 6mm 0 3mm 0;
        }

        p { text-align: justify; margin: 0 0 2.5mm 0; }
        ul, ol { margin: 0 0 3mm 8mm; padding: 0; }
        ul li, ol li { margin-bottom: 1.5mm; text-align: justify; }

        /* ===== TABEL DATA — LEBAR PAKSA 150mm ===== */
        table.data {
            border-collapse: collapse;
            width: 150mm;
            max-width: 150mm;
            table-layout: fixed;
            margin: 2mm 0 5mm 0;
            font-size: 11pt;
        }
        table.data th, table.data td {
            border: 0.75pt solid #000;
            padding: 4pt 6pt;
            vertical-align: top;
            text-align: left;
            word-wrap: break-word;
            word-break: break-word;
            overflow: hidden;
        }
        table.data th {
            font-weight: bold;
            text-align: center;
        }

        /* ===== TABEL INFO — LEBAR PAKSA 150mm ===== */
        table.info {
            width: 150mm;
            max-width: 150mm;
            border-collapse: collapse;
            margin-bottom: 3mm;
            table-layout: fixed;
        }
        table.info td {
            border: none;
            padding: 1mm 2mm;
            vertical-align: top;
            font-size: 12pt;
            word-wrap: break-word;
        }
        table.info td:first-child { width: 55mm; }
        table.info td:nth-child(2) { width: 5mm; text-align: center; }

        .text-center { text-align: center; }
        .text-right  { text-align: right; }
        .bold        { font-weight: bold; }
        .italic      { font-style: italic; }

        /* ===== TTD ===== */
        .signature-section {
            margin-top: 14mm;
            page-break-inside: avoid;
        }
        .sig-table {
            width: 150mm;
            max-width: 150mm;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .sig-table td {
            border: none;
            text-align: center;
            vertical-align: top;
            padding: 0 5mm;
            width: 75mm;
        }
        .sig-place { margin-bottom: 2mm; }
        .sig-role  { font-weight: bold; margin-bottom: 18mm; }
        .sig-name  { font-weight: bold; text-decoration: underline; }

        .page-break { page-break-after: always; }

        .photo-grid { display: table; width: 150mm; margin: 3mm 0; }
        .photo-item {
            display: table-cell;
            width: 75mm;
            padding: 2mm;
            text-align: center;
            vertical-align: top;
        }
        .photo-item img {
            max-width: 100%;
            max-height: 50mm;
            border: 0.75pt solid #000;
        }
        .photo-caption { font-size: 10pt; font-style: italic; margin-top: 1.5mm; }
        .note { font-size: 10pt; font-style: italic; margin-top: 1.5mm; }
    </style>
</head>
<body>

    {{-- KOP --}}
    <div class="kop-header">
        <img src="{{ public_path('images/kop-surat.jpg') }}" alt="Kop Surat">
        <div class="kop-line"></div>
    </div>

    {{-- ISI --}}
    @yield('content')

    {{-- TTD --}}
    <div class="signature-section">
        <table class="sig-table">
            <tr>
                <td>
                    <div class="sig-place">Martapura, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</div>
                    <div class="sig-role">Mengetahui,<br>Direktur</div>
                    <div class="sig-name">{{ $direktur ?? '( .......................... )' }}</div>
                </td>
                <td>
                    <div class="sig-place">Martapura, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY') }}</div>
                    <div class="sig-role">Dibuat Oleh,<br>{{ $adminRole ?? 'Admin' }}</div>
                    <div class="sig-name">{{ $admin ?? auth()->user()->name }}</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>