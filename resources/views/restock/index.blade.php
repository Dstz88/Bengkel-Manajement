@extends('layouts.app')
@section('title', 'Restock - Toko Rasa')
@section('content')
<div class="gr-topbar">
    <div><div class="gr-kicker">Procurement</div><h1 class="gr-title">Restock Produk</h1><p class="gr-subtitle">Tambah stok produk dan otomatis catat mutasi inventory.</p></div>
</div>
<div class="gr-card">
    <div class="gr-card-header"><div><h2 class="gr-card-title">Daftar Produk</h2><p class="gr-card-note">Isi jumlah masuk sesuai satuan produk.</p></div></div>
    <div class="gr-table-wrap">
        <table class="gr-table">
            <thead><tr><th>Produk</th><th>Kategori</th><th>Stok Saat Ini</th><th>Input Restock</th></tr></thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td><p class="gr-product-name">{{ $product->name }}</p><small class="gr-muted">Rp {{ number_format($product->selling_price,0,',','.') }} / {{ $product->unit }}</small></td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td><span class="gr-badge {{ $product->stock <= 10 ? 'gr-badge-yellow' : 'gr-badge-green' }}">{{ $product->stock }} {{ $product->unit }}</span></td>
                        <td>
                            <form action="{{ route('restock.store', $product) }}" method="POST" class="d-flex gap-2 flex-wrap">
                                @csrf
                                <input type="number" name="qty" class="form-control" min="1" placeholder="Qty" style="max-width:120px" required>
                                <input type="text" name="description" class="form-control" placeholder="Catatan supplier / pembelian" style="max-width:260px">
                                <button class="gr-btn gr-btn-green">Tambah</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="gr-empty">Belum ada produk untuk direstock.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
