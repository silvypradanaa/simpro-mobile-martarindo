@extends('pdf.layout')

@section('content')

{{-- JUDUL --}}
<h1 class="doc-title">Laporan Executive Summary</h1>
<div class="doc-subtitle">Periode: {{ $monthName }}</div>

{{-- INFORMASI LAPORAN --}}
<table class="info">
    <tr>
        <td>Tanggal Generate</td>
        <td>:</td>
        <td>{{ $generated_at->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }}</td>
    </tr>
    <tr>
        <td>Digenerate Oleh</td>
        <td>:</td>
        <td>{{ $generated_by }}</td>
    </tr>
</table>

{{-- SNAPSHOT PERUSAHAAN --}}
<h3 class="sub-title">A. Snapshot Perusahaan</h3>
<table class="data">
    <tr>
        <th class="text-center">Total Proyek</th>
        <th class="text-center">Ongoing</th>
        <th class="text-center">Planning</th>
        <th class="text-center">Selesai</th>
        <th class="text-center">SDM Lapangan</th>
    </tr>
    <tr>
        <td class="text-center bold" style="font-size:13pt">{{ $snapshot['total_projects'] }}</td>
        <td class="text-center bold" style="font-size:13pt">{{ $snapshot['ongoing'] }}</td>
        <td class="text-center bold" style="font-size:13pt">{{ $snapshot['planning'] }}</td>
        <td class="text-center bold" style="font-size:13pt">{{ $snapshot['completed'] }}</td>
        <td class="text-center bold" style="font-size:13pt">{{ $snapshot['total_sdm'] }}</td>
    </tr>
</table>

{{-- RINGKASAN FINANSIAL --}}
<h3 class="sub-title">B. Ringkasan Finansial</h3>
<table class="data">
    <tr>
        <th width="60%">Keterangan</th>
        <th width="40%">Nilai (Rp)</th>
    </tr>
    <tr>
        <td>Total Nilai Kontrak (Semua Proyek)</td>
        <td class="text-right">{{ number_format($financial['total_contract'], 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Total Pengeluaran Proyek (Approved)</td>
        <td class="text-right">{{ number_format($financial['total_expense'], 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td class="bold">Estimasi Laba Kotor</td>
        <td class="text-right bold">{{ number_format($financial['estimasi_laba'], 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Kas Masuk Bulan Ini</td>
        <td class="text-right">{{ number_format($financial['kas_masuk_bulan'], 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Kas Keluar Bulan Ini</td>
        <td class="text-right">{{ number_format($financial['kas_keluar_bulan'], 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td class="bold">Saldo Kas Bulan Ini</td>
        <td class="text-right bold">{{ number_format($financial['saldo_kas_bulan'], 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td class="bold">Saldo Kas Keseluruhan</td>
        <td class="text-right bold">{{ number_format($financial['saldo_kas_total'], 0, ',', '.') }}</td>
    </tr>
</table>

{{-- STATUS PROYEK AKTIF --}}
<h3 class="sub-title">C. Status Proyek Aktif</h3>
<table class="data">
    <thead>
        <tr>
            <th width="4%">No</th>
            <th width="24%">Nama Proyek</th>
            <th width="16%">Dinas / Klien</th>
            <th width="9%">Progress</th>
            <th width="10%">Sisa Hari</th>
            <th width="20%">Sisa Anggaran (Rp)</th>
            <th width="17%">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($activeProjects as $p)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ \Illuminate\Support\Str::limit($p->project_name, 32) }}</td>
            <td>{{ \Illuminate\Support\Str::limit($p->client_agency, 20) }}</td>
            <td class="text-center">{{ $p->physical_progress }}%</td>
            <td class="text-center">
                @if($p->info_sisa_hari < 0)
                    Lewat {{ abs($p->info_sisa_hari) }} hari
                @else
                    {{ $p->info_sisa_hari }} hari
                @endif
            </td>
            <td class="text-right">{{ number_format($p->info_sisa_anggaran, 0, ',', '.') }}</td>
            <td class="text-center">
                @if($p->info_analysis === 'On Track')        On Track
                @elseif($p->info_analysis === 'Delay')       Delay
                @else                                        Perlu Perhatian
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center">Tidak ada proyek aktif</td></tr>
        @endforelse
    </tbody>
</table>

<div class="page-break"></div>

{{-- PENGELUARAN PER KATEGORI --}}
<h3 class="sub-title">D. Pengeluaran per Kategori (Approved, Keseluruhan)</h3>
<table class="data">
    <thead>
        <tr>
            <th width="6%">No</th>
            <th width="44%">Kategori</th>
            <th width="30%">Total (Rp)</th>
            <th width="20%">Persentase</th>
        </tr>
    </thead>
    <tbody>
        @forelse($expenseByCategory as $cat)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $cat->category_name }}</td>
            <td class="text-right">{{ number_format($cat->total, 0, ',', '.') }}</td>
            <td class="text-center">
                {{ $financial['total_expense'] > 0 ? number_format(($cat->total / $financial['total_expense']) * 100, 1) : '0,0' }}%
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center">Belum ada pengeluaran</td></tr>
        @endforelse
    </tbody>
    @if($expenseByCategory->count() > 0)
    <tfoot>
        <tr>
            <td colspan="2" class="text-right bold">TOTAL</td>
            <td class="text-right bold">{{ number_format($financial['total_expense'], 0, ',', '.') }}</td>
            <td class="text-center bold">100%</td>
        </tr>
    </tfoot>
    @endif
</table>

{{-- ARUS KAS --}}
<h3 class="sub-title">E. Arus Kas 6 Bulan Terakhir</h3>
<table class="data">
    <thead>
        <tr>
            <th width="22%">Bulan</th>
            <th width="26%">Kas Masuk (Rp)</th>
            <th width="26%">Kas Keluar (Rp)</th>
            <th width="26%">Saldo (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($cashFlow as $cf)
        <tr>
            <td>{{ $cf['bulan'] }}</td>
            <td class="text-right">{{ number_format($cf['masuk'], 0, ',', '.') }}</td>
            <td class="text-right">{{ number_format($cf['keluar'], 0, ',', '.') }}</td>
            <td class="text-right">{{ number_format($cf['saldo'], 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- KINERJA TIM --}}
<h3 class="sub-title">F. Kinerja Tim Lapangan ({{ $monthName }})</h3>
<table class="data">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="30%">Nama</th>
            <th width="15%">Role</th>
            <th width="14%">Proyek</th>
            <th width="18%">Laporan Bulan Ini</th>
            <th width="18%">Terverifikasi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($teamPerformance as $tp)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $tp->reporter->name }}</td>
            <td>{{ ucfirst($tp->reporter->role) }}</td>
            <td class="text-center">{{ $tp->total_projects }}</td>
            <td class="text-center">{{ $tp->total_reports }}</td>
            <td class="text-center">{{ $tp->verified_reports }}</td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Belum ada laporan bulan ini</td></tr>
        @endforelse
    </tbody>
</table>

{{-- REKAP LAPORAN & CUACA --}}
<h3 class="sub-title">G. Rekap Laporan Lapangan dan Cuaca ({{ $monthName }})</h3>
<table class="info">
    <tr><td>Total Laporan</td><td>:</td><td>{{ $reportRecap['total'] }} laporan</td></tr>
    <tr><td>Terverifikasi</td><td>:</td><td>{{ $reportRecap['verified'] }} ({{ $reportRecap['verified_rate'] }}%)</td></tr>
    <tr><td>Pending Verifikasi</td><td>:</td><td>{{ $reportRecap['pending'] }}</td></tr>
    <tr><td>Rata-rata Pekerja per Hari</td><td>:</td><td>{{ $reportRecap['avg_worker'] }} orang</td></tr>
    <tr><td>Cuaca Cerah</td><td>:</td><td>{{ $weatherRecap['sunny'] ?? 0 }} hari</td></tr>
    <tr><td>Cuaca Hujan</td><td>:</td><td>{{ $weatherRecap['rainy'] ?? 0 }} hari</td></tr>
    <tr><td>Cuaca Mendung</td><td>:</td><td>{{ $weatherRecap['cloudy'] ?? 0 }} hari</td></tr>
</table>

<div class="page-break"></div>

{{-- PENGAJUAN DANA --}}
<h3 class="sub-title">H. Rekapitulasi Pengajuan Dana ({{ $monthName }})</h3>
<table class="data">
    <thead>
        <tr>
            <th width="40%">Status</th>
            <th width="25%">Jumlah</th>
            <th width="35%">Total (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Approved / Selesai</td>
            <td class="text-center">{{ $fundRecap['approved_count'] }}</td>
            <td class="text-right">{{ number_format($fundRecap['approved_amount'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Dalam Proses</td>
            <td class="text-center">{{ $fundRecap['pending_count'] }}</td>
            <td class="text-right">{{ number_format($fundRecap['pending_amount'], 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Ditolak</td>
            <td class="text-center">{{ $fundRecap['rejected_count'] }}</td>
            <td class="text-right">{{ number_format($fundRecap['rejected_amount'], 0, ',', '.') }}</td>
        </tr>
    </tbody>
    <tfoot>
        <tr>
            <td class="bold">TOTAL</td>
            <td class="text-center bold">{{ $fundRecap['total'] }}</td>
            <td class="text-right bold">
                {{ number_format($fundRecap['approved_amount'] + $fundRecap['pending_amount'] + $fundRecap['rejected_amount'], 0, ',', '.') }}
            </td>
        </tr>
    </tfoot>
</table>

{{-- STATUS DOKUMEN --}}
<h3 class="sub-title">I. Status Dokumen Perusahaan</h3>
<table class="info">
    <tr><td>Total Dokumen</td><td>:</td><td>{{ $docRecap['total'] }}</td></tr>
    <tr><td>Aktif</td><td>:</td><td>{{ $docRecap['active'] }}</td></tr>
    <tr><td>Expired</td><td>:</td><td>{{ $docRecap['expired'] }}</td></tr>
    <tr><td>Akan Expired (90 hari ke depan)</td><td>:</td><td>{{ $docRecap['expiring'] }}</td></tr>
</table>

@if($docAttention->count() > 0)
<table class="data">
    <thead>
        <tr>
            <th width="35%">Dokumen Perlu Perhatian</th>
            <th width="20%">Nomor</th>
            <th width="22%">Tgl Expired</th>
            <th width="23%">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($docAttention as $doc)
        @php $isExpired = \Carbon\Carbon::parse($doc->expiry_date)->isPast(); @endphp
        <tr>
            <td>{{ $doc->document_name }}</td>
            <td>{{ $doc->document_number }}</td>
            <td class="text-center">{{ \Carbon\Carbon::parse($doc->expiry_date)->format('d/m/Y') }}</td>
            <td class="text-center">
                @if($isExpired) EXPIRED — Segera perpanjang
                @else Akan expired
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

{{-- KESIMPULAN --}}
<h3 class="sub-title">J. Kesimpulan Eksekutif dan Rekomendasi</h3>
@php
    $onTrack    = $activeProjects->where('info_analysis', 'On Track')->count();
    $delay      = $activeProjects->where('info_analysis', 'Delay')->count();
    $perhatian  = $activeProjects->where('info_analysis', 'Perlu Perhatian')->count();
    $overBudget = $activeProjects->where('info_sisa_anggaran', '<', 0)->count();
@endphp
<p>
    Pada periode <strong>{{ $monthName }}</strong>, perusahaan menjalankan
    @if($activeProjects->count() > 0)
        sebanyak {{ $activeProjects->count() }} proyek aktif dengan rincian:
        {{ $onTrack }} proyek berstatus On Track,
        @if($delay > 0){{ $delay }} proyek mengalami delay, @endif
        @if($perhatian > 0){{ $perhatian }} proyek perlu perhatian khusus, @endif
        dan sisanya dalam kondisi normal.
    @else
        tidak ada proyek aktif.
    @endif
    Saldo kas bulan ini tercatat
    <strong>{{ $financial['saldo_kas_bulan'] >= 0 ? 'positif' : 'negatif' }}</strong>
    sebesar Rp {{ number_format(abs($financial['saldo_kas_bulan']), 0, ',', '.') }}.
    Tingkat verifikasi laporan lapangan mencapai {{ $reportRecap['verified_rate'] }}%
    ({{ $reportRecap['verified_rate'] >= 80 ? 'tergolong baik' : 'masih perlu ditingkatkan' }}).
    @if($docRecap['expired'] > 0)
    Selain itu, terdapat {{ $docRecap['expired'] }} dokumen yang sudah expired dan memerlukan tindakan segera.
    @endif
</p>

<p style="margin-top:3mm"><strong>Rekomendasi tindak lanjut:</strong></p>
<ol>
    @if($delay > 0)
    <li>Mempercepat progress {{ $delay }} proyek yang mengalami delay melalui koordinasi intensif dengan tim lapangan.</li>
    @endif
    @if($overBudget > 0)
    <li>Melakukan evaluasi menyeluruh terhadap {{ $overBudget }} proyek yang telah melebihi anggaran.</li>
    @endif
    @if($docRecap['expired'] > 0 || $docRecap['expiring'] > 0)
    <li>Memperpanjang {{ $docRecap['expired'] + $docRecap['expiring'] }} dokumen perusahaan yang sudah/akan expired.</li>
    @endif
    @if($fundRecap['pending_count'] > 0)
    <li>Melakukan review terhadap {{ $fundRecap['pending_count'] }} pengajuan dana yang masih dalam proses.</li>
    @endif
    @if($reportRecap['pending'] > 0)
    <li>Memverifikasi {{ $reportRecap['pending'] }} laporan lapangan yang masih pending.</li>
    @endif
    <li>Mempertahankan monitoring berkala terhadap seluruh proyek aktif untuk memastikan target tercapai.</li>
</ol>

@endsection
