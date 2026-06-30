@extends('pdf.layout')

@section('content')
<!-- Title -->
<div class="title-section">
    <h1>Laporan Pengeluaran Proyek</h1>
    <div class="subtitle">{{ $project->project_name }}</div>
    <div class="subtitle" style="font-size: 10pt;">Periode: {{ $period }}</div>
</div>

<!-- Info Proyek -->
<div class="info-section">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">INFORMASI PROYEK</h3>
    <table class="info-table">
        <tr>
            <td>Kode Proyek</td>
            <td>:</td>
            <td>{{ $project->project_code }}</td>
        </tr>
        <tr>
            <td>Nama Proyek</td>
            <td>:</td>
            <td><strong>{{ $project->project_name }}</strong></td>
        </tr>
        <tr>
            <td>Klien/Instansi</td>
            <td>:</td>
            <td>{{ $project->client_agency }}</td>
        </tr>
        <tr>
            <td>Nilai Kontrak</td>
            <td>:</td>
            <td><strong>Rp {{ number_format($project->contract_value, 0, ',', '.') }}</strong></td>
        </tr>
    </table>
</div>

<!-- Summary Cards -->
<div class="content-section">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">RINGKASAN PENGELUARAN</h3>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
        <tr>
            <td style="border: 1px solid #333; padding: 10px; width: 33%; text-align: center; background-color: #d9edf7;">
                <div style="font-size: 9pt; color: #666;">Total Approved</div>
                <div style="font-size: 14pt; font-weight: bold; color: #5cb85c;">Rp {{ number_format($totalApproved, 0, ',', '.') }}</div>
            </td>
            <td style="border: 1px solid #333; padding: 10px; width: 33%; text-align: center; background-color: #fcf8e3;">
                <div style="font-size: 9pt; color: #666;">Pending Approval</div>
                <div style="font-size: 14pt; font-weight: bold; color: #f0ad4e;">Rp {{ number_format($totalPending, 0, ',', '.') }}</div>
            </td>
            <td style="border: 1px solid #333; padding: 10px; width: 33%; text-align: center; background-color: #f2dede;">
                <div style="font-size: 9pt; color: #666;">Rejected</div>
                <div style="font-size: 14pt; font-weight: bold; color: #d9534f;">Rp {{ number_format($totalRejected, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>
    
    <table class="info-table">
        <tr>
            <td>Sisa Budget</td>
            <td>:</td>
            <td><strong style="color: {{ ($project->contract_value - $totalApproved) >= 0 ? '#5cb85c' : '#d9534f' }}">
                Rp {{ number_format($project->contract_value - $totalApproved, 0, ',', '.') }}
                ({{ $project->contract_value > 0 ? number_format((($project->contract_value - $totalApproved) / $project->contract_value) * 100, 2) : 0 }}%)
            </strong></td>
        </tr>
    </table>
</div>

<!-- Detail Pengeluaran -->
<div class="content-section" style="page-break-inside: avoid;">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">DETAIL PENGELUARAN</h3>
    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="12%">Tanggal</th>
                <th width="15%">Kategori</th>
                <th width="33%">Deskripsi</th>
                <th width="15%" class="text-right">Jumlah</th>
                <th width="10%" class="text-center">Status</th>
                <th width="10%">Approval</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $index => $expense)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y') }}</td>
                <td>{{ $expense->category->category_name }}</td>
                <td>{{ \Illuminate\Support\Str::limit($expense->description, 60) }}</td>
                <td class="text-right">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($expense->approval_status == 'approved')
                        <span style="color: #5cb85c;">●</span> Approved
                    @elseif($expense->approval_status == 'pending')
                        <span style="color: #f0ad4e;">●</span> Pending
                    @else
                        <span style="color: #d9534f;">●</span> Rejected
                    @endif
                </td>
                <td style="font-size: 8pt;">
                    @if($expense->approval_date)
                        {{ \Carbon\Carbon::parse($expense->approval_date)->format('d/m/Y') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data pengeluaran</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- PAGE BREAK -->
<div class="page-break"></div>

<!-- Breakdown by Category -->
@if($byCategory->count() > 0)
<div class="content-section" style="page-break-inside: avoid;">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">PENGELUARAN PER KATEGORI (APPROVED)</h3>
    <table>
        <thead>
            <tr>
                <th width="10%" class="text-center">No</th>
                <th width="50%">Kategori</th>
                <th width="25%" class="text-right">Total</th>
                <th width="15%" class="text-right">%</th>
            </tr>
        </thead>
        <tbody>
            @foreach($byCategory->sortDesc() as $category => $total)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $category }}</td>
                <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                <td class="text-right">{{ $totalApproved > 0 ? number_format(($total / $totalApproved) * 100, 2) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot style="background-color: #f0f0f0; font-weight: bold;">
            <tr>
                <td colspan="2" class="text-right" style="padding: 8px;">TOTAL:</td>
                <td class="text-right" style="padding: 8px;">Rp {{ number_format($totalApproved, 0, ',', '.') }}</td>
                <td class="text-right" style="padding: 8px;">100%</td>
            </tr>
        </tfoot>
    </table>
</div>
@endif

<!-- Kesimpulan -->
<div class="content-section" style="page-break-inside: avoid; margin-top: 20px;">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">ANALISIS & REKOMENDASI</h3>
    <div style="padding: 10px; background-color: #f9f9f9; border-left: 4px solid #333;">
        <p><strong>Realisasi Budget:</strong> {{ $project->contract_value > 0 ? number_format(($totalApproved / $project->contract_value) * 100, 2) : 0 }}% terpakai</p>
        <p><strong>Status Approval:</strong> {{ $expenses->count() > 0 ? number_format(($expenses->where('approval_status', 'approved')->count() / $expenses->count()) * 100, 1) : 0 }}% disetujui</p>
        
        <p style="margin-top: 10px;"><strong>Rekomendasi:</strong></p>
        <ul style="margin-left: 20px; margin-bottom: 0;">
            @if($totalApproved / $project->contract_value > 0.9)
                <li style="color: #d9534f;"><strong>PERINGATAN:</strong> Budget sudah terpakai > 90%, perlu kontrol ketat</li>
            @elseif($totalApproved / $project->contract_value > 0.75)
                <li style="color: #f0ad4e;">Perhatian: Budget sudah terpakai > 75%</li>
            @else
                <li style="color: #5cb85c;">Budget masih aman, lanjutkan monitoring</li>
            @endif
            
            @if($totalPending > 0)
                <li>Terdapat Rp {{ number_format($totalPending, 0, ',', '.') }} menunggu approval</li>
            @endif
            
            <li>Monitor kategori pengeluaran terbesar: {{ $byCategory->sortDesc()->keys()->first() ?? '-' }}</li>
        </ul>
    </div>
</div>
@endsection