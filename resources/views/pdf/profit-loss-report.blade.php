@extends('pdf.layout')

@section('content')
<!-- Title -->
<div class="title-section">
    <h1>Laporan Laba/Rugi</h1>
    <div class="subtitle">{{ $period }}</div>
</div>

<!-- Summary Cards -->
<div class="info-section">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">RINGKASAN KEUANGAN</h3>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
        <tr>
            <td style="border: 1px solid #333; padding: 10px; width: 25%; text-align: center; background-color: #d9edf7;">
                <div style="font-size: 9pt; color: #666;">Pendapatan</div>
                <div style="font-size: 14pt; font-weight: bold; color: #2196F3;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </td>
            <td style="border: 1px solid #333; padding: 10px; width: 25%; text-align: center; background-color: #f2dede;">
                <div style="font-size: 9pt; color: #666;">Biaya Operasional</div>
                <div style="font-size: 14pt; font-weight: bold; color: #d9534f;">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
            </td>
            <td style="border: 1px solid #333; padding: 10px; width: 25%; text-align: center; background-color: {{ $profitLoss >= 0 ? '#dff0d8' : '#f2dede' }};">
                <div style="font-size: 9pt; color: #666;">{{ $profitLoss >= 0 ? 'Laba Bersih' : 'Rugi Bersih' }}</div>
                <div style="font-size: 14pt; font-weight: bold; color: {{ $profitLoss >= 0 ? '#5cb85c' : '#d9534f' }};">
                    Rp {{ number_format(abs($profitLoss), 0, ',', '.') }}
                </div>
            </td>
            <td style="border: 1px solid #333; padding: 10px; width: 25%; text-align: center; background-color: #fcf8e3;">
                <div style="font-size: 9pt; color: #666;">Margin Laba</div>
                <div style="font-size: 14pt; font-weight: bold; color: {{ $profitMargin >= 0 ? '#5cb85c' : '#d9534f' }};">
                    {{ number_format($profitMargin, 2) }}%
                </div>
            </td>
        </tr>
    </table>
</div>

<!-- Laporan Laba/Rugi Format Standar -->
<div class="content-section" style="page-break-inside: avoid;">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">LAPORAN LABA/RUGI</h3>
    <table>
        <tbody>
            <tr style="background-color: #f0f0f0;">
                <td colspan="2" style="padding: 8px; font-weight: bold;">PENDAPATAN</td>
            </tr>
            <tr>
                <td style="padding: 8px 8px 8px 20px;">Pendapatan Proyek ({{ count($projectDetails) }} proyek)</td>
                <td class="text-right" style="padding: 8px;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
            <tr style="background-color: #f0f0f0; font-weight: bold;">
                <td style="padding: 8px;">TOTAL PENDAPATAN</td>
                <td class="text-right" style="padding: 8px;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
            
            <tr style="background-color: #f0f0f0;">
                <td colspan="2" style="padding: 8px; font-weight: bold; padding-top: 15px;">BIAYA OPERASIONAL</td>
            </tr>
            @foreach($expenseByCategory as $category)
            <tr>
                <td style="padding: 8px 8px 8px 20px;">{{ $category->category_name }}</td>
                <td class="text-right" style="padding: 8px;">Rp {{ number_format($category->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr style="background-color: #f0f0f0; font-weight: bold;">
                <td style="padding: 8px;">TOTAL BIAYA OPERASIONAL</td>
                <td class="text-right" style="padding: 8px;">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
            </tr>
            
            <tr style="background-color: {{ $profitLoss >= 0 ? '#dff0d8' : '#f2dede' }}; font-weight: bold; font-size: 12pt;">
                <td style="padding: 12px;">{{ $profitLoss >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH' }}</td>
                <td class="text-right" style="padding: 12px; color: {{ $profitLoss >= 0 ? '#5cb85c' : '#d9534f' }};">
                    Rp {{ number_format(abs($profitLoss), 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- PAGE BREAK -->
<div class="page-break"></div>

<!-- Detail Laba/Rugi per Proyek -->
<div class="content-section" style="page-break-inside: avoid;">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">ANALISIS LABA/RUGI PER PROYEK</h3>
    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="30%">Nama Proyek</th>
                <th width="20%">Klien</th>
                <th width="15%" class="text-right">Pendapatan</th>
                <th width="15%" class="text-right">Biaya</th>
                <th width="15%" class="text-right">Laba/Rugi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projectDetails as $index => $detail)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $detail['project']->project_name }}</td>
                <td>{{ $detail['project']->client_agency }}</td>
                <td class="text-right">Rp {{ number_format($detail['revenue'], 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($detail['expense'], 0, ',', '.') }}</td>
                <td class="text-right" style="color: {{ $detail['profit'] >= 0 ? '#5cb85c' : '#d9534f' }}; font-weight: bold;">
                    Rp {{ number_format(abs($detail['profit']), 0, ',', '.') }}
                    @if($detail['profit'] < 0) (Rugi) @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data proyek pada periode ini</td>
            </tr>
            @endforelse
        </tbody>
        @if(count($projectDetails) > 0)
        <tfoot style="background-color: #f0f0f0; font-weight: bold;">
            <tr>
                <td colspan="3" class="text-right" style="padding: 8px;">TOTAL:</td>
                <td class="text-right" style="padding: 8px;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                <td class="text-right" style="padding: 8px;">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
                <td class="text-right" style="padding: 8px; color: {{ $profitLoss >= 0 ? '#5cb85c' : '#d9534f' }};">
                    Rp {{ number_format(abs($profitLoss), 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>

<!-- Posisi Kas -->
<div class="content-section" style="page-break-inside: avoid; margin-top: 20px;">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">POSISI KAS PERIODE INI</h3>
    <table>
        <tr>
            <td width="50%" style="padding: 8px;">Pemasukan Kas</td>
            <td width="50%" class="text-right" style="padding: 8px; color: #5cb85c;">Rp {{ number_format($cashIncome, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td style="padding: 8px;">Pengeluaran Kas</td>
            <td class="text-right" style="padding: 8px; color: #d9534f;">Rp {{ number_format($cashExpense, 0, ',', '.') }}</td>
        </tr>
        <tr style="background-color: {{ $cashBalance >= 0 ? '#dff0d8' : '#f2dede' }}; font-weight: bold;">
            <td style="padding: 8px;">Saldo Kas Bersih</td>
            <td class="text-right" style="padding: 8px; color: {{ $cashBalance >= 0 ? '#5cb85c' : '#d9534f' }};">
                Rp {{ number_format(abs($cashBalance), 0, ',', '.') }}
                @if($cashBalance < 0) (Defisit) @endif
            </td>
        </tr>
    </table>
</div>

<!-- Kesimpulan & Analisis -->
<div class="content-section" style="page-break-inside: avoid; margin-top: 20px;">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">KESIMPULAN DAN REKOMENDASI</h3>
    <div style="padding: 10px; background-color: #f9f9f9; border-left: 4px solid #333;">
        <p><strong>Status Keuangan {{ $period }}:</strong></p>
        <ul style="margin-left: 20px; margin-bottom: 10px;">
            @if($profitLoss >= 0)
                <li style="color: #5cb85c;"><strong>✓ LABA:</strong> Perusahaan meraih laba bersih Rp {{ number_format($profitLoss, 0, ',', '.') }}</li>
                <li>Margin laba: {{ number_format($profitMargin, 2) }}% dari total pendapatan</li>
            @else
                <li style="color: #d9534f;"><strong>✗ RUGI:</strong> Perusahaan mengalami rugi bersih Rp {{ number_format(abs($profitLoss), 0, ',', '.') }}</li>
                <li style="color: #d9534f;">Biaya operasional melebihi pendapatan</li>
            @endif
            
            <li>Total proyek aktif: {{ count($projectDetails) }} proyek</li>
            <li>Pendapatan dari proyek: Rp {{ number_format($totalRevenue, 0, ',', '.') }}</li>
            <li>Total biaya operasional: Rp {{ number_format($totalExpense, 0, ',', '.') }}</li>
        </ul>
        
        <p style="margin-top: 10px;"><strong>Rekomendasi:</strong></p>
        <ul style="margin-left: 20px; margin-bottom: 0;">
            @if($profitLoss < 0)
                <li style="color: #d9534f;"><strong>URGENT:</strong> Evaluasi struktur biaya dan cari cara efisiensi operasional</li>
                <li>Tingkatkan nilai kontrak proyek atau kurangi biaya tidak produktif</li>
            @elseif($profitMargin < 10)
                <li style="color: #f0ad4e;">Margin laba tipis (< 10%), perlu optimasi biaya</li>
            @else
                <li style="color: #5cb85c;">✓ Kinerja keuangan baik, pertahankan efisiensi operasional</li>
            @endif
            
            @if($cashBalance < 0)
                <li style="color: #d9534f;">⚠️ Arus kas negatif, perlu perbaikan manajemen kas</li>
            @endif
            
            @php
                $projectsWithLoss = collect($projectDetails)->filter(fn($p) => $p['profit'] < 0)->count();
            @endphp
            @if($projectsWithLoss > 0)
                <li style="color: #f0ad4e;">Terdapat {{ $projectsWithLoss }} proyek yang mengalami kerugian</li>
            @endif
            
            <li>Monitor kategori biaya terbesar: {{ $expenseByCategory->sortByDesc('total')->first()->category_name ?? '-' }}</li>
        </ul>
    </div>
</div>
@endsection