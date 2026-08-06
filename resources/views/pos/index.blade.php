@extends('layouts.app')
@section('title', 'Kasir - Toko Rasa')
@push('styles')
<style>
    .pos-layout { display:grid; grid-template-columns: minmax(0,1fr) 390px; gap:20px; align-items:start; }
    .pos-toolbar { display:grid; grid-template-columns: minmax(0,1fr) 220px auto; gap:12px; }
    .pos-product-grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap:14px; padding:20px; }
    .pos-product { border:1px solid var(--gr-line); background:#fffdf8; border-radius:22px; padding:16px; display:flex; flex-direction:column; gap:12px; }
    .pos-product-top { display:flex; justify-content:space-between; gap:10px; align-items:flex-start; }
    .pos-product h3 { font-size:16px; font-weight:900; margin:0; }
    .pos-price { font-size:18px; font-weight:900; color:#163023; }
    .pos-stock { color:var(--gr-muted); font-size:13px; }
    .pos-cart { position:sticky; top:24px; }
    .pos-cart-item { display:flex; justify-content:space-between; gap:14px; padding:16px; border-bottom:1px solid var(--gr-line); }
    .pos-cart-item small { display:block; color:var(--gr-muted); margin-top:4px; }
    .pos-qty { display:flex; align-items:center; gap:8px; margin-top:10px; }
    .pos-qty button { width:30px; height:30px; border:0; border-radius:10px; background:#f4eadb; font-weight:900; }
    .pos-summary { padding:20px; background:#fbf3e7; border-top:1px solid var(--gr-line); }
    @media(max-width:1100px){ .pos-layout{grid-template-columns:1fr}.pos-cart{position:relative;top:auto}.pos-toolbar{grid-template-columns:1fr} }
</style>
@endpush
@section('content')
<div class="gr-topbar">
    <div>
        <div class="gr-kicker">Point of Sale</div>
        <h1 class="gr-title">Kasir Toko</h1>
        <p class="gr-subtitle">Transaksi cepat untuk barang per kardus, renceng, dus, pack, dan karton.</p>
    </div>
    <a href="{{ route('reports.index') }}" class="gr-btn gr-btn-soft">Lihat Laporan</a>
</div>

<div class="pos-layout">
    <section class="gr-card">
        <div class="gr-card-header">
            <form method="GET" action="{{ route('pos.index') }}" class="pos-toolbar w-100">
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari mie instan, kopi sachet, snack...">
                <select name="category_id" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button class="gr-btn gr-btn-dark">Filter</button>
            </form>
        </div>
        <div class="pos-product-grid">
            @forelse($products as $product)
                <div class="pos-product">
                    <div class="pos-product-top">
                        <div>
                            <h3>{{ $product->name }}</h3>
                            <small class="gr-muted">{{ $product->category->name ?? '-' }}</small>
                        </div>
                        <span class="gr-badge {{ $product->stock > 10 ? 'gr-badge-green' : ($product->stock > 0 ? 'gr-badge-yellow' : 'gr-badge-red') }}">{{ $product->stock }} {{ $product->unit }}</span>
                    </div>
                    <div>
                        <div class="pos-price">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</div>
                        <div class="pos-stock">per {{ $product->unit }}</div>
                    </div>
                    <form action="{{ route('pos.add_product') }}" method="POST" class="mt-auto">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button class="gr-btn gr-btn-primary w-100" @disabled($product->stock <= 0)>+ Tambah</button>
                    </form>
                </div>
            @empty
                <div class="gr-empty">Produk tidak ditemukan.</div>
            @endforelse
        </div>
    </section>

    <aside class="gr-card pos-cart">
        <div class="gr-card-header">
            <div>
                <h2 class="gr-card-title">Keranjang</h2>
                <p class="gr-card-note">{{ count($cart) }} jenis item dipilih.</p>
            </div>
        </div>
        <div id="cart-items">
            @include('pos._cart_items', ['cart' => $cart])
        </div>
        @php $total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']); @endphp
        <form action="{{ route('pos.checkout') }}" method="POST" class="pos-summary">
            @csrf
            <div class="d-flex justify-content-between mb-3"><span class="fw-bold">Total Belanja</span><strong class="fs-4">Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
            <label class="form-label">Uang Bayar</label>
            <input type="number" name="paid_amount" class="form-control mb-3" min="0" value="{{ $total }}" required>
            <button class="gr-btn gr-btn-primary w-100" @disabled(count($cart) == 0)>Checkout Transaksi</button>
        </form>
    </aside>
</div>
@endsection
