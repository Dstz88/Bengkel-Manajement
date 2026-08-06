@extends('layouts.app')
@section('title', 'Inventory Log - Toko Rasa')
@section('content')
<div class="gr-topbar">
    <div><div class="gr-kicker">Stock Movement</div><h1 class="gr-title">Inventory Log</h1><p class="gr-subtitle">Riwayat keluar-masuk stok dari transaksi kasir dan restock manual.</p></div>
    <form action="{{ route('inventory.reset') }}" method="POST" onsubmit="return confirm('Reset semua log inventory?')">@csrf @method('DELETE')<button class="gr-btn gr-btn-danger">Reset Log</button></form>
</div>
<div class="gr-card">
    <div class="gr-card-header"><div><h2 class="gr-card-title">Mutasi Stok</h2><p class="gr-card-note">Catatan audit stok toko.</p></div></div>
    <div class="gr-table-wrap">
        <table class="gr-table">
            <thead><tr><th>Tanggal</th><th>Produk</th><th>Tipe</th><th>Qty</th><th>Sebelum</th><th>Sesudah</th><th>Keterangan</th></tr></thead>
            <tbody>
                @forelse($stockLogs as $log)
                    <tr>
                        <td>{{ $log->created_at?->format('d M Y H:i') }}</td>
                        <td><p class="gr-product-name">{{ $log->product_name ?? $log->product->name ?? '-' }}</p></td>
                        <td><span class="gr-badge {{ $log->type == 'out' ? 'gr-badge-red' : 'gr-badge-green' }}">{{ strtoupper($log->type) }}</span></td>
                        <td><strong>{{ $log->qty }}</strong></td>
                        <td>{{ $log->stock_before ?? '-' }}</td>
                        <td>{{ $log->stock_after ?? '-' }}</td>
                        <td class="gr-muted">{{ $log->description ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="gr-empty">Belum ada log inventory.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
