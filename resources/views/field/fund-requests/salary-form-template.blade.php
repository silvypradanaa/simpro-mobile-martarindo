<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Tanda Tangan Penerima Upah</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            background: #fff;
            padding: 20px 30px;
        }
        .kop {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .kop img { max-width: 100%; max-height: 90px; }
        .judul {
            text-align: center;
            margin-bottom: 16px;
        }
        .judul h2 {
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: underline;
        }
        .info-table { width: 100%; margin-bottom: 16px; }
        .info-table td { padding: 4px 6px; vertical-align: top; font-size: 12px; }
        .info-table td:first-child { width: 165px; }
        .info-table td:nth-child(2) { width: 10px; }
        .dots {
            border-bottom: 1px dotted #000;
            display: inline-block;
            min-width: 200px;
        }
        .tabel-pekerja {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11.5px;
        }
        .tabel-pekerja th {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: center;
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .tabel-pekerja td {
            border: 1px solid #000;
            padding: 18px 8px 4px 8px;
            text-align: center;
            height: 42px;
        }
        .tabel-pekerja td.nama { text-align: left; }
        .tabel-pekerja tr.total td {
            padding: 6px 8px;
            height: auto;
            font-weight: bold;
        }
        .ttd-section {
            margin-top: 24px;
            display: flex;
            justify-content: space-between;
        }
        .ttd-box { text-align: center; width: 28%; }
        .ttd-box .jabatan { font-weight: bold; font-size: 11.5px; margin-bottom: 2px; }
        .ttd-box .sub-jabatan { font-weight: normal; font-size: 11px; margin-bottom: 4px; }
        .ttd-box .ruang-ttd {
            border-bottom: 1px solid #000;
            min-width: 140px;
            height: 65px;
            margin: 4px auto;
        }
        .ttd-box .label-nama { font-size: 11px; margin-top: 5px; }
        .catatan {
            font-size: 10px;
            color: #555;
            margin-top: 16px;
            border-top: 1px solid #ccc;
            padding-top: 8px;
        }
        @media print {
            body { padding: 10px 15px; }
            .no-print { display: none !important; }
            @page { size: A4 portrait; margin: 12mm 15mm; }
        }
    </style>
</head>
<body>

    {{-- Tombol Print --}}
    <div class="no-print" style="text-align:right;margin-bottom:12px">
        <button onclick="window.print()"
                style="padding:8px 20px;background:#0d6efd;color:#fff;border:none;border-radius:5px;cursor:pointer;font-size:13px">
            🖨️ Print Form
        </button>
        <a href="{{ url()->previous() }}"
           style="padding:8px 20px;background:#6c757d;color:#fff;border:none;border-radius:5px;cursor:pointer;font-size:13px;text-decoration:none;margin-left:8px">
            ← Kembali
        </a>
    </div>

    {{-- KOP SURAT --}}
    <div class="kop">
        <img src="{{ asset('images/kop_surat.jpg') }}" alt="PT. Martarindo Berkah Gemilang">
    </div>

    {{-- JUDUL --}}
    <div class="judul">
        <h2>Daftar Penerima Upah Pekerja</h2>
    </div>

    {{-- INFORMASI ISIAN --}}
    <table class="info-table">
        <tr>
            <td>Tanggal Pembayaran</td>
            <td>:</td>
            <td><span class="dots">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></td>
        </tr>
        <tr>
            <td>Nama Proyek</td>
            <td>:</td>
            <td><span class="dots">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></td>
        </tr>
        <tr>
            <td>Jumlah Upah</td>
            <td>:</td>
            <td>Rp &nbsp;<span class="dots">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></td>
        </tr>
        <tr>
            <td>Periode Pekerjaan</td>
            <td>:</td>
            <td>
                Upah dari tanggal &nbsp;
                <span class="dots" style="min-width:80px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
                &nbsp; s/d &nbsp;
                <span class="dots" style="min-width:80px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
            </td>
        </tr>
        <tr>
            <td>Keterangan Pekerjaan</td>
            <td>:</td>
            <td>
                <span class="dots" style="min-width:320px">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </span>
            </td>
        </tr>
    </table>

    {{-- TABEL PEKERJA --}}
    <table class="tabel-pekerja">
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:32%">Nama Pekerja</th>
                <th style="width:13%">Jumlah Hari</th>
                <th style="width:20%">Jumlah Upah (Rp)</th>
                <th style="width:30%">Tanda Tangan Penerima</th>
            </tr>
        </thead>
        <tbody>
            @for($i = 1; $i <= 15; $i++)
            <tr>
                <td>{{ $i }}</td>
                <td class="nama"></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            @endfor
            <tr class="total">
                <td colspan="3" style="text-align:right;padding-right:12px">TOTAL</td>
                <td></td>
                <td style="font-size:10px;color:#555;text-align:left;padding-left:8px">*Jumlah pekerja: ............. orang</td>
            </tr>
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <div class="ttd-section">
        <div class="ttd-box">
            <div class="jabatan">Yang Bertanggung Jawab</div>
            <div class="sub-jabatan">(Mandor / Supervisor)</div>
            <div class="ruang-ttd"></div>
            <div class="label-nama">
                Nama :
                <span class="dots" style="min-width:110px">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </span>
            </div>
        </div>

        <div class="ttd-box">
            <div class="jabatan">Diverifikasi Oleh</div>
            <div class="sub-jabatan">(Admin)</div>
            <div class="ruang-ttd"></div>
            <div class="label-nama">
                Nama :
                <span class="dots" style="min-width:110px">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </span>
            </div>
        </div>

        <div class="ttd-box">
            <div class="jabatan">Mengetahui</div>
            <div class="sub-jabatan">(Direktur)</div>
            <div class="ruang-ttd"></div>
            <div class="label-nama">
                Nama :
                <span class="dots" style="min-width:110px">
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </span>
            </div>
        </div>
    </div>

    <div class="catatan">
        * Form ini wajib diisi lengkap dan ditandatangani oleh seluruh pekerja penerima upah.<br>
        * Setelah semua tanda tangan terkumpul, foto/scan form ini dan upload ke aplikasi SIMPRO Mobile.
    </div>

</body>
</html>
