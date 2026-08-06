@extends('layouts.app')
@section('title', 'Produk - Toko Rasa')

@section('content')
<div class="gr-topbar">
    <div>
        <div class="gr-kicker">Master Data</div>
        <h1 class="gr-title">Produk</h1>
        <p class="gr-subtitle">Kelola SKU makanan lengkap dengan kategori, satuan, modal, harga jual, stok, dan status penjualan.</p>
    </div>
    <a href="{{ route('products.create') }}" class="gr-btn gr-btn-primary">+ Tambah Produk</a>
</div>

<div class="gr-card">
    <div class="gr-card-header">
        <div>
            <h2 class="gr-card-title">Daftar Produk</h2>
            <p class="gr-card-note">Total {{ $products->count() }} produk tersimpan.</p>
        </div>
        <span class="gr-badge gr-badge-neutral">CRUD Produk</span>
    </div>
    <div class="gr-table-wrap">
        <table class="gr-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Modal</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <p class="gr-product-name">{{ $product->name }}</p>
                            <small class="gr-muted">SKU #{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</small>
                        </td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td><span class="gr-badge gr-badge-neutral">{{ $product->unit }}</span></td>
                        <td>Rp {{ number_format($product->cost_price, 0, ',', '.') }}</td>
                        <td class="gr-money">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                        <td><strong>{{ $product->stock }}</strong></td>
                        <td>
                            @if($product->is_active)
                                <span class="gr-badge gr-badge-green">Aktif</span>
                            @else
                                <span class="gr-badge gr-badge-red">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="gr-actions">
                                <a href="{{ route('products.edit', $product) }}" class="gr-btn gr-btn-soft gr-btn-sm">Edit</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="gr-btn gr-btn-danger gr-btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="gr-empty">Belum ada produk. Tambahkan produk pertama kamu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
