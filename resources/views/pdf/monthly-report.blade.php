@extends('pdf.layout')

@section('content')

{{-- JUDUL --}}
<h1 class="doc-title">Laporan Rekap Bulanan Proyek</h1>
<div class="doc-subtitle">Periode: {{ $month }}</div>

{{-- RINGKASAN EKSEKUTIF --}}
<h3 class="sub-title">A. Ringkasan Eksekutif</h3>
<table class="data">
    <tr>
        <th width="25%" class="text-center">Total Proyek</th>
        <th width="25%" class="text-center">Proyek Ongoing</th>
        <th width="25%" class="text-center">Proyek Selesai</th>
        <th width="25%" class="text-center">Total Laporan</th>
    </tr>
    <tr>
        <td class="text-center bold" style="font-size:13pt">{{ $totalProjects }}</td>
        <td class="text-center bold" style="font-size:13pt">{{ $ongoingProjects }}</td>
        <td class="text-center bold" style="font-size:13pt">{{ $completedProjects }}</td>
        <td class="text-center bold" style="font-size:13pt">{{ $totalReports }}</td>
    </tr>
</table>

<table class="info">
    <tr>
        <td>Total Pengeluaran Bulan Ini</td>
        <td>:</td>
        <td><strong>Rp {{ number_format($totalExpenses, 0, ',', '.') }}</strong></td>
    </tr>
    <tr>
        <td>Proyek Bermasalah</td>
        <td>:</td>
        <td><strong>{{ count($problemProjects) }} proyek</strong></td>
    </tr>
    <tr>
        <td>Proyek Selesai Bulan Ini</td>
        <td>:</td>
        <td><strong>{{ $completedThisMonth->count() }} proyek</strong></td>
    </tr>
</table>

{{-- REKAP SEMUA PROYEK --}}
<h3 class="sub-title">B. Rekap Seluruh Proyek</h3>
<table class="data" style="page-break-inside: avoid;">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="25%">Nama Proyek</th>
            <th width="20%">Klien</th>
            <th width="12%">Progress</th>
            <th width="13%">Status</th>
            <th width="10%">Laporan</th>
            <th width="15%" class="text-right" style="text-align:right">Pengeluaran (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($projects as $index => $project)
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td>{{ $project->project_name }}</td>
            <td>{{ $project->client_agency }}</td>
            <td class="text-center bold">{{ $project->physical_progress }}%</td>
            <td class="text-center">{{ ucfirst($project->status) }}</td>
            <td class="text-center">{{ $project->fieldReports->count() }}</td>
            <td class="text-right">
                {{ number_format($project->expenses->where('approval_status', 'approved')->sum('amount'), 0, ',', '.') }}
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center">Tidak ada proyek pada periode ini</td></tr>
        @endforelse
    </tbody>
    @if($projects->count() > 0)
    <tfoot>
        <tr>
            <td colspan="6" class="text-right bold">TOTAL PENGELUARAN</td>
            <td class="text-right bold">{{ number_format($totalExpenses, 0, ',', '.') }}</td>
        </tr>
    </tfoot>
    @endif
</table>

<div class="page-break"></div>

{{-- PROYEK SELESAI BULAN INI --}}
@if($completedThisMonth->count() > 0)
<h3 class="sub-title">C. Proyek Selesai Bulan Ini ({{ $completedThisMonth->count() }})</h3>
<table class="data" style="page-break-inside: avoid;">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="30%">Nama Proyek</th>
            <th width="25%">Klien</th>
            <th width="15%">Tanggal Selesai</th>
            <th width="25%" class="text-right" style="text-align:right">Nilai Kontrak (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($completedThisMonth as $index => $project)
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td>{{ $project->project_name }}</td>
            <td>{{ $project->client_agency }}</td>
            <td>{{ \Carbon\Carbon::parse($project->end_date)->format('d M Y') }}</td>
            <td class="text-right">{{ number_format($project->contract_value, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" class="text-right bold">TOTAL NILAI PROYEK SELESAI</td>
            <td class="text-right bold">{{ number_format($completedThisMonth->sum('contract_value'), 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>
@endif

{{-- PROYEK BERMASALAH --}}
@if(count($problemProjects) > 0)
<h3 class="sub-title">D. Proyek yang Memerlukan Perhatian ({{ count($problemProjects) }})</h3>
<table class="data" style="page-break-inside: avoid;">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="30%">Nama Proyek</th>
            <th width="20%">Klien</th>
            <th width="12%">Progress</th>
            <th width="33%">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($problemProjects as $index => $project)
        @php
            $projectStartDate = \Carbon\Carbon::parse($project->start_date);
            $projectEndDate   = \Carbon\Carbon::parse($project->end_date);
            $duration         = $projectStartDate->diffInDays($projectEndDate);
            $elapsed          = $projectStartDate->diffInDays(\Carbon\Carbon::now());
            $timeProgress     = $duration > 0 ? ($elapsed / $duration) * 100 : 0;
            $remaining        = max(0, $projectEndDate->diffInDays(\Carbon\Carbon::now()));
        @endphp
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td>{{ $project->project_name }}</td>
            <td>{{ $project->client_agency }}</td>
            <td class="text-center bold">{{ $project->physical_progress }}%</td>
            <td>
                @if($project->physical_progress < 50)
                    Progress rendah (di bawah 50%).
                @endif
                @if($project->physical_progress < $timeProgress - 10)
                    Delay dari target waktu (target: {{ round($timeProgress, 1) }}%).
                @endif
                @if($remaining <= 7 && $remaining > 0)
                    Deadline {{ $remaining }} hari lagi.
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

{{-- KESIMPULAN --}}
<h3 class="sub-title">E. Kesimpulan dan Rekomendasi</h3>
<p>
    Pada periode <strong>{{ $month }}</strong>, perusahaan menjalankan total
    <strong>{{ $totalProjects }}</strong> proyek dengan tingkat penyelesaian sebesar
    <strong>{{ $totalProjects > 0 ? round(($completedProjects / $totalProjects) * 100, 1) : 0 }}%</strong>.
    Sebanyak <strong>{{ $totalReports }}</strong> laporan lapangan tercatat dengan total realisasi pengeluaran
    sebesar <strong>Rp {{ number_format($totalExpenses, 0, ',', '.') }}</strong>.
</p>

<p>Adapun rekomendasi tindak lanjut adalah sebagai berikut:</p>
<ol>
    @if(count($problemProjects) > 0)
        <li><strong>Urgent:</strong> {{ count($problemProjects) }} proyek memerlukan perhatian khusus dan percepatan pelaksanaan.</li>
    @else
        <li>Seluruh proyek berjalan sesuai rencana yang telah ditetapkan.</li>
    @endif

    @if($completedThisMonth->count() > 0)
        <li>{{ $completedThisMonth->count() }} proyek berhasil diselesaikan pada periode ini dengan total nilai kontrak Rp {{ number_format($completedThisMonth->sum('contract_value'), 0, ',', '.') }}.</li>
    @endif

    @if($totalReports < $ongoingProjects * 20)
        <li>Frekuensi pelaporan perlu ditingkatkan (rata-rata {{ $ongoingProjects > 0 ? round($totalReports / $ongoingProjects, 1) : 0 }} laporan per proyek).</li>
    @endif

    <li>Melanjutkan monitoring progres secara berkala untuk seluruh proyek yang sedang berjalan.</li>
    <li>Mengevaluasi alokasi anggaran khususnya pada proyek dengan pengeluaran tinggi.</li>
</ol>

@endsection