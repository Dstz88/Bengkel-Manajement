@extends('layouts.app')
@section('title', 'Edit Produk - Toko Rasa')
@section('content')
<div class="gr-topbar">
    <div>
        <div class="gr-kicker">Update</div>
        <h1 class="gr-title">Edit Produk</h1>
        <p class="gr-subtitle">Perbarui data produk tanpa mengacaukan histori stok.</p>
    </div>
    <a href="{{ route('products.index') }}" class="gr-btn gr-btn-soft">Kembali</a>
</div>
<div class="gr-card pad">
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

<div class="gr-form-grid">
    <div>
        <label class="form-label">Nama Produk</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" placeholder="Contoh: Indomie Goreng 1 Kardus" required>
    </div>
    <div>
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Satuan</label>
        <select name="unit" class="form-select" required>
            @foreach (['kardus','renceng','dus','pack','karton','bal','pcs'] as $unit)
                <option value="{{ $unit }}" @selected(old('unit', $product->unit ?? 'kardus') == $unit)>{{ ucfirst($unit) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label">Stok Awal</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}" min="0" {{ isset($product) ? 'readonly' : '' }} required>
        @isset($product)<small class="gr-muted">Stok diubah melalui menu Restock agar log inventory tetap rapi.</small>@endisset
    </div>
    <div>
        <label class="form-label">Harga Modal</label>
        <input type="number" name="cost_price" class="form-control" value="{{ old('cost_price', $product->cost_price ?? '') }}" min="0" required>
    </div>
    <div>
        <label class="form-label">Harga Jual</label>
        <input type="number" name="selling_price" class="form-control" value="{{ old('selling_price', $product->selling_price ?? '') }}" min="0" required>
    </div>
    <div class="form-check form-switch mt-2">
        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $product->is_active ?? true))>
        <label class="form-check-label fw-bold" for="is_active">Produk aktif dijual</label>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger gr-alert mt-4">
        <strong>Validasi gagal:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <div class="gr-actions mt-4">
            <button class="gr-btn gr-btn-primary">Update Produk</button>
            <a href="{{ route('products.index') }}" class="gr-btn gr-btn-soft">Batal</a>
        </div>
    </form>
</div>
@endsection
