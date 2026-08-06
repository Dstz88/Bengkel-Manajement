@extends('layouts.app')
@section('title', 'Laporan - Toko Rasa')
@section('content')
<div class="gr-topbar">
    <div><div class="gr-kicker">Sales Performance</div><h1 class="gr-title">Laporan Penjualan</h1><p class="gr-subtitle">Ringkasan transaksi, omzet, profit, dan produk terlaris hari ini.</p></div>
    <div class="gr-actions"><a href="{{ route('reports.closing') }}" class="gr-btn gr-btn-dark">Closing Harian</a><form action="{{ route('reports.reset') }}" method="POST" onsubmit="return confirm('Reset semua laporan transaksi?')">@csrf @method('DELETE')<button class="gr-btn gr-btn-danger">Reset</button></form></div>
</div>
<div class="gr-stat-grid">
    <div class="gr-stat"><small>Omzet Hari Ini</small><strong>Rp {{ number_format($todaySales,0,',','.') }}</strong><span>Gross sales</span></div>
    <div class="gr-stat"><small>Profit Hari Ini</small><strong>Rp {{ number_format($todayProfit,0,',','.') }}</strong><span>Estimasi margin</span></div>
    <div class="gr-stat"><small>Transaksi</small><strong>{{ $todayTransactions }}</strong><span>Nota hari ini</span></div>
    <div class="gr-stat"><small>Best Seller</small><strong style="font-size:22px">{{ $bestSeller->product_name ?? '-' }}</strong><span>{{ $bestSeller->total_qty ?? 0 }} item terjual</span></div>
</div>
<div class="gr-card">
    <div class="gr-card-header"><div><h2 class="gr-card-title">Transaksi Terbaru</h2><p class="gr-card-note">10 transaksi terakhir.</p></div></div>
    <div class="gr-table-wrap">
        <table class="gr-table">
            <thead><tr><th>Invoice</th><th>Tanggal</th><th>Total</th><th>Bayar</th><th>Kembalian</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td><p class="gr-product-name">{{ $trx->invoice_number }}</p></td>
                        <td>{{ $trx->transaction_date ? \Carbon\Carbon::parse($trx->transaction_date)->format('d M Y H:i') : '-' }}</td>
                        <td class="gr-money">Rp {{ number_format($trx->total_price,0,',','.') }}</td>
                        <td>Rp {{ number_format($trx->paid_amount,0,',','.') }}</td>
                        <td>Rp {{ number_format($trx->change_amount,0,',','.') }}</td>
                        <td><a href="{{ route('transactions.show', $trx) }}" class="gr-btn gr-btn-soft gr-btn-sm">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="gr-empty">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
