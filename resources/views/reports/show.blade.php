@extends('layouts.app')
@section('title', 'Detail Transaksi - Toko Rasa')
@section('content')
<div class="gr-topbar">
    <div><div class="gr-kicker">Transaction Detail</div><h1 class="gr-title">{{ $transaction->invoice_number }}</h1><p class="gr-subtitle">Detail produk dalam transaksi.</p></div>
    <div class="gr-actions"><a href="{{ route('transactions.receipt', $transaction) }}" class="gr-btn gr-btn-primary">Cetak Struk</a><a href="{{ route('reports.index') }}" class="gr-btn gr-btn-soft">Kembali</a></div>
</div>
<div class="gr-card mb-4">
    <div class="gr-card-header"><h2 class="gr-card-title">Item Transaksi</h2></div>
    <div class="gr-table-wrap"><table class="gr-table"><thead><tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th><th>Profit</th></tr></thead><tbody>
        @foreach($transaction->items as $item)
            <tr><td><p class="gr-product-name">{{ $item->product_name }}</p><small class="gr-muted">{{ $item->product_unit }}</small></td><td>{{ $item->qty }}</td><td>Rp {{ number_format($item->selling_price,0,',','.') }}</td><td class="gr-money">Rp {{ number_format($item->subtotal,0,',','.') }}</td><td>Rp {{ number_format($item->profit,0,',','.') }}</td></tr>
        @endforeach
    </tbody></table></div>
</div>
<div class="gr-stat-grid">
    <div class="gr-stat"><small>Total</small><strong>Rp {{ number_format($transaction->total_price,0,',','.') }}</strong></div>
    <div class="gr-stat"><small>Bayar</small><strong>Rp {{ number_format($transaction->paid_amount,0,',','.') }}</strong></div>
    <div class="gr-stat"><small>Kembali</small><strong>Rp {{ number_format($transaction->change_amount,0,',','.') }}</strong></div>
    <div class="gr-stat"><small>Profit</small><strong>Rp {{ number_format($transaction->total_profit,0,',','.') }}</strong></div>
</div>
@endsection
