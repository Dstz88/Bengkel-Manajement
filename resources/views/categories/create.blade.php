@extends('layouts.app')
@section('title', 'Tambah Kategori - Toko Rasa')
@section('content')
<div class="gr-topbar"><div><div class="gr-kicker">Create</div><h1 class="gr-title">Tambah Kategori</h1><p class="gr-subtitle">Buat kategori baru untuk mengelompokkan produk.</p></div><a href="{{ route('categories.index') }}" class="gr-btn gr-btn-soft">Kembali</a></div>
<div class="gr-card pad"><form action="{{ route('categories.store') }}" method="POST">@csrf

<div>
    <label class="form-label">Nama Kategori</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" placeholder="Contoh: Mie Instan, Kopi Sachet, Snack" required>
</div>
@if ($errors->any())
    <div class="alert alert-danger gr-alert mt-4">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="gr-actions mt-4"><button class="gr-btn gr-btn-primary">Simpan Kategori</button><a href="{{ route('categories.index') }}" class="gr-btn gr-btn-soft">Batal</a></div></form></div>
@endsection
