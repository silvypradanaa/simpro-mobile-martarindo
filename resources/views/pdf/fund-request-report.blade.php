@extends('pdf.layout')

@section('content')

{{-- JUDUL --}}
<h1 class="doc-title">Laporan Pengajuan Dana</h1>
<div class="doc-subtitle">
    Periode: {{ \Carbon\Carbon::parse($start_date)->locale('id')->isoFormat('D MMMM YYYY') }}
    s/d {{ \Carbon\Carbon::parse($end_date)->locale('id')->isoFormat('D MMMM YYYY') }}
</div>

{{-- INFORMASI LAPORAN --}}
<h3 class="sub-title">A. Informasi Laporan</h3>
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
    <tr>
        <td>Total Data</td>
        <td>:</td>
        <td><strong>{{ $summary['total_requests'] }} Pengajuan</strong></td>
    </tr>
</table>

{{-- RINGKASAN --}}
<h3 class="sub-title">B. Ringkasan</h3>
<table class="data">
    <tr>
        <th width="25%" class="text-center">Total Pengajuan</th>
        <th width="25%" class="text-center">Approved / Selesai</th>
        <th width="25%" class="text-center">Pending</th>
        <th width="25%" class="text-center">Rejected</th>
    </tr>
    <tr>
        <td class="text-center bold" style="font-size:13pt">{{ $summary['total_requests'] }}</td>
        <td class="text-center bold" style="font-size:13pt">{{ $summary['approved_count'] }}</td>
        <td class="text-center bold" style="font-size:13pt">{{ $summary['pending_count'] }}</td>
        <td class="text-center bold" style="font-size:13pt">{{ $summary['rejected_count'] }}</td>
    </tr>
    <tr>
        <td class="text-center">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</td>
        <td class="text-center">Rp {{ number_format($summary['approved_amount'], 0, ',', '.') }}</td>
        <td class="text-center">Rp {{ number_format($summary['pending_amount'], 0, ',', '.') }}</td>
        <td class="text-center">Rp {{ number_format($summary['rejected_amount'], 0, ',', '.') }}</td>
    </tr>
</table>

{{-- DETAIL TABEL --}}
<h3 class="sub-title">C. Detail Pengajuan Dana</h3>
<table class="data">
    <thead>
        <tr>
            <th width="4%">No</th>
            <th width="10%">Tanggal</th>
            <th width="16%">Pengaju</th>
            <th width="20%">Proyek</th>
            <th width="13%">Kategori</th>
            <th width="14%">Jumlah (Rp)</th>
            <th width="11%">Status</th>
            <th width="12%">Diproses</th>
        </tr>
    </thead>
    <tbody>
        @forelse($fundRequests as $index => $fundRequest)
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td>{{ $fundRequest->request_date->format('d/m/Y') }}</td>
            <td>
                {{ $fundRequest->requester->name }}<br>
                <span style="font-size:9pt">{{ ucfirst($fundRequest->requester->role) }}</span>
            </td>
            <td>
                {{ \Illuminate\Support\Str::limit($fundRequest->project->project_name, 28) }}<br>
                <span style="font-size:9pt">{{ $fundRequest->project->project_code }}</span>
            </td>
            <td>{{ $fundRequest->category->category_name ?? '-' }}</td>
            <td class="text-right">{{ number_format($fundRequest->amount, 0, ',', '.') }}</td>
            <td class="text-center">
                @if($fundRequest->status === 'pending')              Pending
                @elseif($fundRequest->status === 'waiting_director') Tunggu Direktur
                @elseif($fundRequest->status === 'director_approved') Direktur ACC
                @elseif($fundRequest->status === 'approved')         Approved
                @elseif($fundRequest->status === 'waiting_proof')    Tunggu Bukti
                @elseif($fundRequest->status === 'completed')        Selesai
                @else                                                Rejected
                @endif
            </td>
            <td>
                @if($fundRequest->approver)
                    {{ $fundRequest->approver->name }}<br>
                    <span style="font-size:9pt">{{ $fundRequest->approved_at->format('d/m/Y') }}</span>
                @elseif($fundRequest->directorApprover)
                    {{ $fundRequest->directorApprover->name }}<br>
                    <span style="font-size:9pt">Direktur</span>
                @else
                    &mdash;
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">Tidak ada data pengajuan dana pada periode ini.</td>
        </tr>
        @endforelse
    </tbody>
    @if($fundRequests->count() > 0)
    <tfoot>
        <tr>
            <td colspan="5" class="text-right bold">TOTAL KESELURUHAN</td>
            <td class="text-right bold">{{ number_format($summary['total_amount'], 0, ',', '.') }}</td>
            <td colspan="2"></td>
        </tr>
    </tfoot>
    @endif
</table>

@if($fundRequests->count() > 0)

<div class="page-break"></div>

{{-- BREAKDOWN KATEGORI --}}
<h3 class="sub-title">D. Breakdown per Kategori (Approved)</h3>
@php
    $categoryBreakdown = $fundRequests
        ->whereIn('status', ['approved','waiting_proof','completed'])
        ->groupBy('category_id')
        ->map(fn($items) => [
            'name'  => $items->first()->category->category_name ?? '-',
            'count' => $items->count(),
            'total' => $items->sum('amount'),
        ])
        ->sortByDesc('total');
    $totalApproved = $summary['approved_amount'];
@endphp
<table class="data">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="40%">Kategori</th>
            <th width="18%">Jumlah Pengajuan</th>
            <th width="22%">Total (Rp)</th>
            <th width="15%">Persentase</th>
        </tr>
    </thead>
    <tbody>
        @forelse($categoryBreakdown as $cat)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $cat['name'] }}</td>
            <td class="text-center">{{ $cat['count'] }}</td>
            <td class="text-right">{{ number_format($cat['total'], 0, ',', '.') }}</td>
            <td class="text-center">
                {{ $totalApproved > 0 ? number_format(($cat['total'] / $totalApproved) * 100, 1) : '0,0' }}%
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center">Belum ada pengajuan yang disetujui.</td></tr>
        @endforelse
    </tbody>
    @if($categoryBreakdown->count() > 0)
    <tfoot>
        <tr>
            <td colspan="3" class="text-right bold">TOTAL</td>
            <td class="text-right bold">{{ number_format($totalApproved, 0, ',', '.') }}</td>
            <td class="text-center bold">100%</td>
        </tr>
    </tfoot>
    @endif
</table>

{{-- BREAKDOWN STATUS --}}
<h3 class="sub-title">E. Breakdown per Status</h3>
<table class="data">
    <thead>
        <tr>
            <th width="35%">Status</th>
            <th width="20%">Jumlah</th>
            <th width="28%">Total (Rp)</th>
            <th width="17%">Persentase</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Approved / Selesai</td>
            <td class="text-center">{{ $summary['approved_count'] }}</td>
            <td class="text-right">{{ number_format($summary['approved_amount'], 0, ',', '.') }}</td>
            <td class="text-center">
                {{ $summary['total_amount'] > 0 ? number_format(($summary['approved_amount'] / $summary['total_amount']) * 100, 1) : '0,0' }}%
            </td>
        </tr>
        <tr>
            <td>Pending / Dalam Proses</td>
            <td class="text-center">{{ $summary['pending_count'] }}</td>
            <td class="text-right">{{ number_format($summary['pending_amount'], 0, ',', '.') }}</td>
            <td class="text-center">
                {{ $summary['total_amount'] > 0 ? number_format(($summary['pending_amount'] / $summary['total_amount']) * 100, 1) : '0,0' }}%
            </td>
        </tr>
        <tr>
            <td>Rejected</td>
            <td class="text-center">{{ $summary['rejected_count'] }}</td>
            <td class="text-right">{{ number_format($summary['rejected_amount'], 0, ',', '.') }}</td>
            <td class="text-center">
                {{ $summary['total_amount'] > 0 ? number_format(($summary['rejected_amount'] / $summary['total_amount']) * 100, 1) : '0,0' }}%
            </td>
        </tr>
    </tbody>
    <tfoot>
        <tr>
            <td class="bold">TOTAL</td>
            <td class="text-center bold">{{ $summary['total_requests'] }}</td>
            <td class="text-right bold">{{ number_format($summary['total_amount'], 0, ',', '.') }}</td>
            <td class="text-center bold">100%</td>
        </tr>
    </tfoot>
</table>

{{-- ANALISIS --}}
<h3 class="sub-title">F. Analisis dan Kesimpulan</h3>
@php
    $approvalRate  = $summary['total_requests'] > 0 ? ($summary['approved_count'] / $summary['total_requests']) * 100 : 0;
    $rejectionRate = $summary['total_requests'] > 0 ? ($summary['rejected_count'] / $summary['total_requests']) * 100 : 0;
@endphp
<p>
    Pada periode <strong>{{ \Carbon\Carbon::parse($start_date)->locale('id')->isoFormat('D MMMM YYYY') }}
    s/d {{ \Carbon\Carbon::parse($end_date)->locale('id')->isoFormat('D MMMM YYYY') }}</strong>,
    tercatat sebanyak <strong>{{ $summary['total_requests'] }} pengajuan dana</strong>
    dengan total nilai <strong>Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</strong>.
    Tingkat persetujuan (approval rate) mencapai <strong>{{ number_format($approvalRate, 1) }}%</strong>
    dengan tingkat penolakan (rejection rate) sebesar <strong>{{ number_format($rejectionRate, 1) }}%</strong>.
    @if($summary['pending_count'] > 0)
    Terdapat <strong>{{ $summary['pending_count'] }} pengajuan</strong> senilai
    <strong>Rp {{ number_format($summary['pending_amount'], 0, ',', '.') }}</strong>
    yang masih menunggu review.
    @endif
    @if($categoryBreakdown->count() > 0)
    Kategori dengan pengajuan terbesar adalah <strong>{{ $categoryBreakdown->first()['name'] }}</strong>
    sebanyak {{ $categoryBreakdown->first()['count'] }} pengajuan
    dengan total Rp {{ number_format($categoryBreakdown->first()['total'], 0, ',', '.') }}.
    @endif
</p>

<p style="margin-top:3mm">
    @if($approvalRate >= 80)
        Berdasarkan analisis di atas, tingkat persetujuan yang tinggi menunjukkan bahwa pengajuan dana
        umumnya sudah sesuai dengan prosedur dan kebutuhan proyek yang berjalan.
    @elseif($approvalRate >= 50)
        Tingkat persetujuan berada pada level moderat. Perlu dilakukan review lebih lanjut
        untuk meningkatkan kualitas pengajuan dana yang diajukan oleh tim lapangan.
    @else
        Tingkat persetujuan tergolong rendah. Diperlukan sosialisasi prosedur pengajuan dana
        kepada tim lapangan agar pengajuan ke depan lebih sesuai dengan ketentuan perusahaan.
    @endif
</p>

@endif

@endsection