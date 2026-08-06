@extends('layouts.app')
@section('title', 'Edit Kategori - Toko Rasa')
@section('content')
<div class="gr-topbar"><div><div class="gr-kicker">Update</div><h1 class="gr-title">Edit Kategori</h1><p class="gr-subtitle">Perbarui nama kategori produk.</p></div><a href="{{ route('categories.index') }}" class="gr-btn gr-btn-soft">Kembali</a></div>
<div class="gr-card pad"><form action="{{ route('categories.update', $category) }}" method="POST">@csrf @method('PUT')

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

<div class="gr-actions mt-4"><button class="gr-btn gr-btn-primary">Update Kategori</button><a href="{{ route('categories.index') }}" class="gr-btn gr-btn-soft">Batal</a></div></form></div>
@endsection
