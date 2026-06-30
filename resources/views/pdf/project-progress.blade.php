@extends('pdf.layout')

@section('content')

{{-- JUDUL --}}
<h1 class="doc-title">Laporan Progress Proyek</h1>
<div class="doc-subtitle">
    Periode: {{ \Carbon\Carbon::parse($project->start_date)->locale('id')->isoFormat('D MMMM YYYY') }}
    s/d {{ \Carbon\Carbon::parse($project->end_date)->locale('id')->isoFormat('D MMMM YYYY') }}
</div>

{{-- INFORMASI PROYEK --}}
<h3 class="sub-title">A. Informasi Proyek</h3>
<table class="info">
    <tr><td>Kode Proyek</td><td>:</td><td>{{ $project->project_code }}</td></tr>
    <tr><td>Nama Proyek</td><td>:</td><td>{{ $project->project_name }}</td></tr>
    <tr><td>Klien / Instansi</td><td>:</td><td>{{ $project->client_agency }}</td></tr>
    <tr><td>Nilai Kontrak</td><td>:</td><td>Rp {{ number_format($project->contract_value, 0, ',', '.') }}</td></tr>
    <tr><td>Tanggal Mulai</td><td>:</td><td>{{ \Carbon\Carbon::parse($project->start_date)->locale('id')->isoFormat('D MMMM YYYY') }}</td></tr>
    <tr><td>Tanggal Selesai</td><td>:</td><td>{{ \Carbon\Carbon::parse($project->end_date)->locale('id')->isoFormat('D MMMM YYYY') }}</td></tr>
    <tr><td>Durasi Proyek</td><td>:</td><td>{{ $duration }} hari</td></tr>
    <tr><td>Status</td><td>:</td><td><strong>{{ strtoupper($project->status) }}</strong></td></tr>
</table>

{{-- PROGRESS FISIK --}}
<h3 class="sub-title">B. Progress Fisik dan Waktu</h3>
<table class="data">
    <tr>
        <th width="40%">Indikator</th>
        <th width="35%">Nilai</th>
        <th width="25%">Keterangan</th>
    </tr>
    <tr>
        <td>Progress Fisik Pekerjaan</td>
        <td class="text-center bold">{{ $project->physical_progress }}%</td>
        <td class="text-center">
            @if($project->physical_progress >= 75) Baik
            @elseif($project->physical_progress >= 50) Sedang
            @else Perlu Perhatian
            @endif
        </td>
    </tr>
    <tr>
        <td>Waktu Berjalan</td>
        <td class="text-center">{{ $elapsed }} dari {{ $duration }} hari ({{ round($timeProgress, 2) }}%)</td>
        <td class="text-center">{{ $remaining }} hari tersisa</td>
    </tr>
    <tr>
        <td>Status Analisis</td>
        <td class="text-center bold" colspan="2">
            @if($status_analysis == 'On Track')
                ON TRACK
            @elseif($status_analysis == 'Delay')
                DELAY
            @else
                NEED ATTENTION
            @endif
        </td>
    </tr>
</table>

{{-- RINGKASAN LAPORAN LAPANGAN --}}
<h3 class="sub-title">C. Ringkasan Laporan Lapangan</h3>
<table class="data" style="page-break-inside: avoid;">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="15%">Tanggal</th>
            <th width="20%">Pelapor</th>
            <th width="40%">Aktivitas</th>
            <th width="10%">Pekerja</th>
            <th width="10%">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($project->fieldReports->take(10) as $index => $report)
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($report->report_date)->locale('id')->isoFormat('D MMM Y') }}</td>
            <td>{{ $report->reporter->name }}</td>
            <td>{{ \Illuminate\Support\Str::limit($report->activity_description, 80) }}</td>
            <td class="text-center">{{ $report->worker_count }}</td>
            <td class="text-center">
                @if($report->verified_by) Verified
                @else Pending
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Belum ada laporan lapangan</td></tr>
        @endforelse
    </tbody>
</table>
<p class="note">*Menampilkan maksimal 10 laporan terakhir.</p>

{{-- HALAMAN BARU --}}
<div class="page-break"></div>

{{-- REALISASI PENGELUARAN --}}
<h3 class="sub-title">D. Realisasi Pengeluaran</h3>
<table class="data" style="page-break-inside: avoid;">
    <tr>
        <th width="40%">Keterangan</th>
        <th width="35%" class="text-right" style="text-align:right">Jumlah (Rp)</th>
        <th width="25%" class="text-right" style="text-align:right">Persentase</th>
    </tr>
    <tr>
        <td>Nilai Kontrak</td>
        <td class="text-right">{{ number_format($project->contract_value, 0, ',', '.') }}</td>
        <td class="text-right">100%</td>
    </tr>
    <tr>
        <td>Total Pengeluaran (Approved)</td>
        <td class="text-right">{{ number_format($totalExpense, 0, ',', '.') }}</td>
        <td class="text-right">{{ $project->contract_value > 0 ? number_format(($totalExpense / $project->contract_value) * 100, 2) : 0 }}%</td>
    </tr>
    <tr>
        <td class="bold">Sisa Budget</td>
        <td class="text-right bold">{{ number_format($project->contract_value - $totalExpense, 0, ',', '.') }}</td>
        <td class="text-right bold">{{ $project->contract_value > 0 ? number_format((($project->contract_value - $totalExpense) / $project->contract_value) * 100, 2) : 0 }}%</td>
    </tr>
</table>

{{-- DOKUMENTASI FOTO --}}
@if($project->fieldReports->pluck('photos')->flatten()->count() > 0)
<h3 class="sub-title">E. Dokumentasi Foto Progres</h3>
<div class="photo-grid">
    @foreach($project->fieldReports->pluck('photos')->flatten()->take(4) as $index => $photo)
        @if($index % 2 == 0 && $index > 0)
            </div><div class="photo-grid" style="margin-top: 3mm;">
        @endif
        <div class="photo-item">
            <img src="{{ public_path('storage/' . $photo->photo_path) }}" alt="Foto {{ $index + 1 }}">
            <div class="photo-caption">
                Foto {{ $index + 1 }} &mdash;
                {{ \Carbon\Carbon::parse($photo->created_at)->locale('id')->isoFormat('D MMM Y') }}
            </div>
        </div>
    @endforeach
</div>
<p class="note">*Menampilkan maksimal 4 foto terakhir dari laporan lapangan.</p>
@endif

{{-- KESIMPULAN --}}
<h3 class="sub-title">F. Kesimpulan dan Rekomendasi</h3>
<p>
    Berdasarkan data laporan progress proyek pada periode di atas, dapat disimpulkan bahwa proyek
    <strong>{{ $project->project_name }}</strong> berada dalam status <strong>{{ $status_analysis }}</strong>
    dengan capaian progress fisik {{ $project->physical_progress }}% terhadap target waktu sebesar
    {{ round($timeProgress, 2) }}%. Realisasi anggaran mencapai
    {{ $project->contract_value > 0 ? number_format(($totalExpense / $project->contract_value) * 100, 2) : 0 }}%
    dari nilai kontrak yang ditetapkan.
</p>
<p>Adapun rekomendasi tindak lanjut adalah sebagai berikut:</p>
<ol>
    @if($status_analysis == 'Delay')
        <li>Mempercepat pelaksanaan pekerjaan untuk mengejar target waktu yang telah ditetapkan.</li>
        <li>Mengevaluasi kendala di lapangan dan mencari solusi yang tepat dengan segera.</li>
    @elseif($status_analysis == 'On Track')
        <li>Mempertahankan kecepatan pelaksanaan pekerjaan sesuai jadwal yang telah disusun.</li>
        <li>Melakukan monitoring secara berkala untuk memastikan progres tetap berjalan baik.</li>
    @else
        <li>Meningkatkan intensitas monitoring progress harian di lapangan.</li>
        <li>Mengidentifikasi potensi hambatan sedini mungkin dan mengantisipasinya.</li>
    @endif
    @if($project->contract_value > 0 && ($totalExpense / $project->contract_value) > 0.8)
        <li>Memberikan perhatian khusus terhadap pengeluaran yang sudah mencapai
            {{ number_format(($totalExpense / $project->contract_value) * 100, 2) }}% dari nilai kontrak.</li>
    @endif
</ol>

@endsection