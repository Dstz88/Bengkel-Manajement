@extends('layouts.app')
@section('title', 'Closing Harian - Toko Rasa')
@section('content')
<div class="gr-topbar"><div><div class="gr-kicker">Daily Closing</div><h1 class="gr-title">Closing Harian</h1><p class="gr-subtitle">Rekap operasional kasir hari ini sebelum tutup toko.</p></div><a href="{{ route('reports.index') }}" class="gr-btn gr-btn-soft">Kembali</a></div>
<div class="gr-card pad">
    <div class="gr-kicker">{{ now()->translatedFormat('l, d F Y') }}</div>
    <h2 class="gr-card-title mb-4">Ringkasan Akhir Hari</h2>
    <div class="gr-stat-grid mb-0">
        <div class="gr-stat"><small>Omzet</small><strong>Rp {{ number_format($todaySales,0,',','.') }}</strong></div>
        <div class="gr-stat"><small>Profit</small><strong>Rp {{ number_format($todayProfit,0,',','.') }}</strong></div>
        <div class="gr-stat"><small>Transaksi</small><strong>{{ $todayTransactions }}</strong></div>
        <div class="gr-stat"><small>Best Seller</small><strong style="font-size:22px">{{ $bestSeller->product_name ?? '-' }}</strong><span>{{ $bestSeller->total_qty ?? 0 }} item</span></div>
    </div>
</div>
@endsection
