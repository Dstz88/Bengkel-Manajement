@extends('layouts.app')
@section('title', 'Kategori - Toko Rasa')
@section('content')
<div class="gr-topbar">
    <div>
        <div class="gr-kicker">Master Data</div>
        <h1 class="gr-title">Kategori Produk</h1>
        <p class="gr-subtitle">Kelompokkan produk agar kasir dan admin lebih cepat menemukan barang.</p>
    </div>
    <a href="{{ route('categories.create') }}" class="gr-btn gr-btn-primary">+ Tambah Kategori</a>
</div>
<div class="gr-card">
    <div class="gr-card-header">
        <div>
            <h2 class="gr-card-title">Daftar Kategori</h2>
            <p class="gr-card-note">Total {{ $categories->count() }} kategori.</p>
        </div>
    </div>
    <div class="gr-table-wrap">
        <table class="gr-table">
            <thead><tr><th>Kategori</th><th>Jumlah Produk</th><th>Dibuat</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td><p class="gr-product-name">{{ $category->name }}</p></td>
                        <td><span class="gr-badge gr-badge-neutral">{{ $category->products->count() }} produk</span></td>
                        <td>{{ $category->created_at?->format('d M Y') }}</td>
                        <td>
                            <div class="gr-actions">
                                <a href="{{ route('categories.edit', $category) }}" class="gr-btn gr-btn-soft gr-btn-sm">Edit</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="gr-btn gr-btn-danger gr-btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="gr-empty">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
