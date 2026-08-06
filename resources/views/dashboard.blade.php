@extends('layouts.app')
@section('title', 'Dashboard - Toko Rasa')

@section('content')
<div class="gr-topbar">
    <div>
        <div class="gr-kicker">Command Center</div>
        <h1 class="gr-title">Dashboard Toko</h1>
        <p class="gr-subtitle">Pantau stok, potensi keuntungan, dan sinyal restock untuk produk makanan seperti mie instan, kopi sachet, snack, dan bumbu dapur.</p>
    </div>
    <div class="gr-date-pill">{{ now()->translatedFormat('d M Y') }}</div>
</div>

<div class="gr-stat-grid">
    <div class="gr-stat">
        <small>Total Produk</small>
        <strong>{{ $totalProducts }}</strong>
        <span>SKU aktif/nonaktif</span>
    </div>
    <div class="gr-stat">
        <small>Kategori</small>
        <strong>{{ $totalCategories }}</strong>
        <span>Segmentasi barang</span>
    </div>
    <div class="gr-stat">
        <small>Total Stok</small>
        <strong>{{ number_format($totalStock) }}</strong>
        <span>Akumulasi semua satuan</span>
    </div>
    <div class="gr-stat">
        <small>Potensi Margin</small>
        <strong>Rp {{ number_format($totalPotentialProfit ?? 0, 0, ',', '.') }}</strong>
        <span>Estimasi laba dari stok</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="gr-card">
            <div class="gr-card-header">
                <div>
                    <h2 class="gr-card-title">Produk Perlu Restock</h2>
                    <p class="gr-card-note">Stok rendah wajib diprioritaskan supaya transaksi tidak putus.</p>
                </div>
                <a href="{{ route('restock.index') }}" class="gr-btn gr-btn-primary">Restock Sekarang</a>
            </div>
            <div class="gr-table-wrap">
                <table class="gr-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lowStockProducts as $product)
                            <tr>
                                <td>
                                    <p class="gr-product-name">{{ $product->name }}</p>
                                    <small class="gr-muted">Rp {{ number_format($product->selling_price, 0, ',', '.') }} / {{ $product->unit }}</small>
                                </td>
                                <td>{{ $product->category->name ?? '-' }}</td>
                                <td><strong>{{ $product->stock }}</strong> {{ $product->unit }}</td>
                                <td><span class="gr-badge {{ $product->stock <= 3 ? 'gr-badge-red' : 'gr-badge-yellow' }}">{{ $product->stock <= 3 ? 'Kritis' : 'Menipis' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="gr-empty">Semua stok masih aman. Mantap, operasional aman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="gr-card pad h-100">
            <div class="gr-kicker">Business Insight</div>
            <h2 class="gr-card-title mb-3">Rekomendasi Operasional</h2>
            <div class="d-grid gap-3">
                <div class="p-3 rounded-4" style="background:#fbf3e7;border:1px solid var(--gr-line)">
                    <strong>Prioritaskan barang fast-moving.</strong>
                    <p class="gr-muted mb-0 mt-1">Mie instan kardus dan kopi sachet renceng biasanya cepat keluar, jadi jangan tunggu stok habis.</p>
                </div>
                <div class="p-3 rounded-4" style="background:#fbf3e7;border:1px solid var(--gr-line)">
                    <strong>Gunakan harga beli vs jual.</strong>
                    <p class="gr-muted mb-0 mt-1">Data margin dari sistem bisa jadi bahan evaluasi produk yang paling worth untuk distok.</p>
                </div>
                <div class="p-3 rounded-4" style="background:#fbf3e7;border:1px solid var(--gr-line)">
                    <strong>Rapikan kategori.</strong>
                    <p class="gr-muted mb-0 mt-1">Kategori yang jelas bikin kasir lebih cepat saat transaksi.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
