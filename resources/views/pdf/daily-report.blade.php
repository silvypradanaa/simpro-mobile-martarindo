@extends('pdf.layout')

@section('content')
<!-- Title -->
<div class="title-section">
    <h1>Laporan Rekap Harian Lapangan</h1>
    <div class="subtitle">{{ $date }}</div>
</div>

<!-- Info Laporan -->
<div class="info-section">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">RINGKASAN LAPORAN</h3>
    <table class="info-table">
        @if($project)
        <tr>
            <td>Proyek</td>
            <td>:</td>
            <td><strong>{{ $project->project_name }}</strong></td>
        </tr>
        <tr>
            <td>Klien/Instansi</td>
            <td>:</td>
            <td>{{ $project->client_agency }}</td>
        </tr>
        @else
        <tr>
            <td>Cakupan</td>
            <td>:</td>
            <td><strong>Semua Proyek</strong></td>
        </tr>
        @endif
        <tr>
            <td>Tanggal Laporan</td>
            <td>:</td>
            <td>{{ $date }}</td>
        </tr>
        <tr>
            <td>Total Laporan</td>
            <td>:</td>
            <td><strong>{{ $totalReports }} laporan</strong></td>
        </tr>
        <tr>
            <td>Total Pekerja</td>
            <td>:</td>
            <td><strong>{{ $totalWorkers }} orang</strong></td>
        </tr>
        <tr>
            <td>Status Verifikasi</td>
            <td>:</td>
            <td><strong>{{ $verifiedCount }}/{{ $totalReports }} ({{ $verifiedPercentage }}%)</strong></td>
        </tr>
        <tr>
            <td>Kondisi Cuaca</td>
            <td>:</td>
            <td>
                @foreach($weatherCounts as $weather => $count)
                    @if($weather == 'sunny') ☀️ Cerah: {{ $count }}x
                    @elseif($weather == 'rainy') 🌧️ Hujan: {{ $count }}x
                    @elseif($weather == 'cloudy') ☁️ Berawan: {{ $count }}x
                    @endif
                    @if(!$loop->last) | @endif
                @endforeach
            </td>
        </tr>
    </table>
</div>

<!-- Detail Laporan per Entry -->
<div class="content-section" style="page-break-inside: avoid;">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">DETAIL AKTIVITAS LAPANGAN</h3>
    
    @forelse($reports as $index => $report)
        <!-- Laporan Item -->
        <div style="margin-bottom: 15px; padding: 10px; border: 1px solid #ddd; background-color: #f9f9f9; page-break-inside: avoid;">
            <table style="width: 100%; border: none; margin-bottom: 8px;">
                <tr>
                    <td style="border: none; padding: 2px 0; width: 150px;"><strong>Laporan #{{ $index + 1 }}</strong></td>
                    <td style="border: none; padding: 2px 0;">{{ \Carbon\Carbon::parse($report->created_at)->locale('id')->isoFormat('HH:mm') }} WIB</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 2px 0;"><strong>Proyek:</strong></td>
                    <td style="border: none; padding: 2px 0;">{{ $report->project->project_name }}</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 2px 0;"><strong>Pelapor:</strong></td>
                    <td style="border: none; padding: 2px 0;">{{ $report->reporter->name }} ({{ ucfirst($report->reporter->role) }})</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 2px 0;"><strong>Lokasi GPS:</strong></td>
                    <td style="border: none; padding: 2px 0;">
                        @if($report->latitude && $report->longitude)
                            {{ $report->latitude }}, {{ $report->longitude }}
                        @else
                            Tidak tersedia
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="border: none; padding: 2px 0;"><strong>Jumlah Pekerja:</strong></td>
                    <td style="border: none; padding: 2px 0;">{{ $report->worker_count }} orang</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 2px 0;"><strong>Cuaca:</strong></td>
                    <td style="border: none; padding: 2px 0;">
                        @if($report->weather == 'sunny') ☀️ Cerah
                        @elseif($report->weather == 'rainy') 🌧️ Hujan
                        @elseif($report->weather == 'cloudy') ☁️ Berawan
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="border: none; padding: 2px 0;"><strong>Progress Hari Ini:</strong></td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $report->physical_progress_today }}%</strong></td>
                </tr>
                <tr>
                    <td style="border: none; padding: 2px 0; vertical-align: top;"><strong>Status:</strong></td>
                    <td style="border: none; padding: 2px 0;">
                        @if($report->verified_by)
                            ✓ Verified oleh {{ $report->verifier->name ?? 'Admin' }}
                        @else
                            ⏳ Pending Verification
                        @endif
                    </td>
                </tr>
            </table>
            
            <div style="margin-top: 8px;">
                <strong>Aktivitas:</strong>
                <p style="margin: 5px 0; text-align: justify;">{{ $report->activity_description }}</p>
            </div>
            
            @if($report->problems)
            <div style="margin-top: 8px;">
                <strong>Kendala/Masalah:</strong>
                <p style="margin: 5px 0; text-align: justify; color: #d9534f;">{{ $report->problems }}</p>
            </div>
            @endif
            
            @if($report->notes)
            <div style="margin-top: 8px;">
                <strong>Catatan Verifikasi:</strong>
                <p style="margin: 5px 0; text-align: justify; font-style: italic; color: #5bc0de;">{{ $report->notes }}</p>
            </div>
            @endif
            
            <!-- Foto Dokumentasi -->
            @if($report->photos->count() > 0)
            <div style="margin-top: 10px;">
                <strong>Dokumentasi Foto ({{ $report->photos->count() }} foto):</strong>
                <div class="photo-grid" style="margin-top: 5px;">
                    @foreach($report->photos->take(2) as $photo)
                    <div class="photo-item">
                        <img src="{{ public_path('storage/' . $photo->photo_path) }}" alt="Foto" style="max-height: 150px;">
                    </div>
                    @endforeach
                </div>
                @if($report->photos->count() > 2)
                <p style="font-size: 9pt; font-style: italic; margin-top: 3px;">*Menampilkan 2 dari {{ $report->photos->count() }} foto</p>
                @endif
            </div>
            @endif
        </div>
        
        <!-- Page break setiap 2 laporan -->
        @if(($index + 1) % 2 == 0 && !$loop->last)
        <div class="page-break"></div>
        @endif
        
    @empty
        <p class="text-center" style="padding: 20px; background-color: #f0f0f0;">Tidak ada laporan pada tanggal ini.</p>
    @endforelse
</div>

<!-- Kesimpulan -->
@if($totalReports > 0)
<div class="content-section" style="page-break-inside: avoid; margin-top: 20px;">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">KESIMPULAN</h3>
    <div style="padding: 10px; background-color: #f9f9f9; border-left: 4px solid #333;">
        <ul style="margin-left: 20px; margin-bottom: 0;">
            <li>Total aktivitas lapangan tercatat: <strong>{{ $totalReports }} laporan</strong></li>
            <li>Total tenaga kerja yang bekerja: <strong>{{ $totalWorkers }} orang</strong></li>
            <li>Tingkat verifikasi laporan: <strong>{{ $verifiedPercentage }}%</strong></li>
            @if($verifiedPercentage < 50)
            <li style="color: #d9534f;">⚠️ Perhatian: Masih banyak laporan yang belum diverifikasi</li>
            @endif
            @if($weatherCounts->get('rainy', 0) > 0)
            <li style="color: #f0ad4e;">⚠️ Terdapat {{ $weatherCounts->get('rainy') }} laporan dengan kondisi hujan</li>
            @endif
            <li>Kondisi umum cuaca: 
                @php
                    $dominantWeather = $weatherCounts->sortDesc()->keys()->first();
                @endphp
                @if($dominantWeather == 'sunny') ☀️ Cerah (kondusif untuk pekerjaan)
                @elseif($dominantWeather == 'rainy') 🌧️ Hujan (mungkin menghambat pekerjaan)
                @elseif($dominantWeather == 'cloudy') ☁️ Berawan
                @endif
            </li>
        </ul>
    </div>
</div>
@endif
@endsection