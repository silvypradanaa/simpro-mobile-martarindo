@extends('pdf.layout')

@section('content')
<!-- Title -->
<div class="title-section">
    <h1>Laporan Kas Kantor</h1>
    <div class="subtitle">{{ $periodText }}</div>
</div>

<!-- Summary Cards -->
<div class="info-section">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">RINGKASAN KAS</h3>
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
        <tr>
            <td style="border: 1px solid #333; padding: 10px; width: 25%; text-align: center; background-color: #f0f0f0;">
                <div style="font-size: 9pt; color: #666;">Saldo Awal</div>
                <div style="font-size: 14pt; font-weight: bold; color: #333;">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</div>
            </td>
            <td style="border: 1px solid #333; padding: 10px; width: 25%; text-align: center; background-color: #d9edf7;">
                <div style="font-size: 9pt; color: #666;">Total Pemasukan</div>
                <div style="font-size: 14pt; font-weight: bold; color: #5cb85c;">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
            </td>
            <td style="border: 1px solid #333; padding: 10px; width: 25%; text-align: center; background-color: #f2dede;">
                <div style="font-size: 9pt; color: #666;">Total Pengeluaran</div>
                <div style="font-size: 14pt; font-weight: bold; color: #d9534f;">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
            </td>
            <td style="border: 1px solid #333; padding: 10px; width: 25%; text-align: center; background-color: {{ $saldoAkhir >= 0 ? '#dff0d8' : '#f2dede' }};">
                <div style="font-size: 9pt; color: #666;">Saldo Akhir</div>
                <div style="font-size: 14pt; font-weight: bold; color: {{ $saldoAkhir >= 0 ? '#5cb85c' : '#d9534f' }};">
                    Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>
    
    <table class="info-table">
        <tr>
            <td>Periode Laporan</td>
            <td>:</td>
            <td><strong>{{ $period }}</strong></td>
        </tr>
        <tr>
            <td>Total Transaksi</td>
            <td>:</td>
            <td><strong>{{ $transactions->count() }} transaksi</strong></td>
        </tr>
        <tr>
            <td>Mutasi Bersih</td>
            <td>:</td>
            <td><strong style="color: {{ ($totalIncome - $totalExpense) >= 0 ? '#5cb85c' : '#d9534f' }}">
                Rp {{ number_format($totalIncome - $totalExpense, 0, ',', '.') }}
            </strong></td>
        </tr>
    </table>
</div>

<!-- Tabel Transaksi -->
<div class="content-section" style="page-break-inside: avoid;">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">DETAIL TRANSAKSI KAS</h3>
    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="12%">Tanggal</th>
                <th width="10%" class="text-center">Tipe</th>
                <th width="38%">Deskripsi</th>
                <th width="17%" class="text-right">Pemasukan</th>
                <th width="17%" class="text-right">Pengeluaran</th>
            </tr>
        </thead>
        <tbody>
            @php $runningBalance = $saldoAwal; @endphp
            @forelse($transactions as $index => $transaction)
            @php
                if ($transaction->transaction_type == 'income') {
                    $runningBalance += $transaction->amount;
                } else {
                    $runningBalance -= $transaction->amount;
                }
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}</td>
                <td class="text-center">
                    @if($transaction->transaction_type == 'income')
                        <span style="color: #5cb85c;">▲ IN</span>
                    @else
                        <span style="color: #d9534f;">▼ OUT</span>
                    @endif
                </td>
                <td>{{ $transaction->description }}</td>
                <td class="text-right" style="color: #5cb85c;">
                    @if($transaction->transaction_type == 'income')
                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
                <td class="text-right" style="color: #d9534f;">
                    @if($transaction->transaction_type == 'expense')
                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada transaksi pada periode ini</td>
            </tr>
            @endforelse
        </tbody>
        @if($transactions->count() > 0)
        <tfoot style="background-color: #f0f0f0; font-weight: bold;">
            <tr>
                <td colspan="4" class="text-right" style="padding: 8px;">TOTAL:</td>
                <td class="text-right" style="padding: 8px; color: #5cb85c;">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </td>
                <td class="text-right" style="padding: 8px; color: #d9534f;">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </td>
            </tr>
            <tr style="background-color: {{ $saldoAkhir >= 0 ? '#dff0d8' : '#f2dede' }};">
                <td colspan="4" class="text-right" style="padding: 8px;">SALDO AKHIR:</td>
                <td colspan="2" class="text-right" style="padding: 8px; color: {{ $saldoAkhir >= 0 ? '#5cb85c' : '#d9534f' }};">
                    Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>

<!-- Analisis Kas -->
<div class="content-section" style="page-break-inside: avoid; margin-top: 20px;">
    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #333; padding-bottom: 5px;">ANALISIS ARUS KAS</h3>
    <div style="padding: 10px; background-color: #f9f9f9; border-left: 4px solid #333;">
        <p><strong>Perubahan Kas:</strong> 
            @if($totalIncome - $totalExpense >= 0)
                <span style="color: #5cb85c;">✓ Surplus Rp {{ number_format($totalIncome - $totalExpense, 0, ',', '.') }}</span>
            @else
                <span style="color: #d9534f;">✗ Defisit Rp {{ number_format(abs($totalIncome - $totalExpense), 0, ',', '.') }}</span>
            @endif
        </p>
        
        <p><strong>Rasio Pemasukan vs Pengeluaran:</strong> 
            {{ $totalExpense > 0 ? number_format(($totalIncome / $totalExpense) * 100, 2) : 0 }}%
        </p>
        
        <p style="margin-top: 10px;"><strong>Kesimpulan:</strong></p>
        <ul style="margin-left: 20px; margin-bottom: 0;">
            @if($saldoAkhir < 0)
                <li style="color: #d9534f;"><strong>PERINGATAN:</strong> Saldo kas negatif, segera tambah pemasukan atau kurangi pengeluaran</li>
            @elseif($saldoAkhir < $saldoAwal * 0.5)
                <li style="color: #f0ad4e;">Perhatian: Saldo kas turun signifikan dari awal periode</li>
            @else
                <li style="color: #5cb85c;">Kondisi kas stabil atau meningkat</li>
            @endif
            
            @if($totalIncome > $totalExpense)
                <li style="color: #5cb85c;">✓ Arus kas positif pada periode ini</li>
            @else
                <li style="color: #d9534f;">✗ Pengeluaran melebihi pemasukan pada periode ini</li>
            @endif
            
            <li>Total transaksi: {{ $transactions->count() }} transaksi ({{ $transactions->where('transaction_type', 'income')->count() }} pemasukan, {{ $transactions->where('transaction_type', 'expense')->count() }} pengeluaran)</li>
        </ul>
    </div>
</div>
@endsection