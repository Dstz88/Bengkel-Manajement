<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $transaction->invoice_number }}</title>
    <style>
        body{font-family:Arial,sans-serif;background:#f5f1e8;margin:0;padding:30px;color:#1b241d}.receipt{max-width:420px;margin:auto;background:#fff;padding:26px;border-radius:18px;box-shadow:0 20px 50px rgba(0,0,0,.12)}h1{text-align:center;margin:0;font-size:24px}.muted{text-align:center;color:#777;font-size:13px}.line{border-top:1px dashed #aaa;margin:16px 0}.row{display:flex;justify-content:space-between;gap:14px;margin:8px 0}.item{margin:12px 0}.item strong{display:block}.total{font-size:18px;font-weight:800}.btns{display:flex;gap:10px;justify-content:center;margin-top:18px}.btn{padding:10px 14px;border-radius:10px;border:0;text-decoration:none;background:#ef8f2f;color:#182117;font-weight:800}.btn.secondary{background:#163023;color:#fff}@media print{body{background:#fff;padding:0}.receipt{box-shadow:none}.btns{display:none}}
    </style>
</head>
<body>
<div class="receipt">
    <h1>Toko Rasa</h1>
    <p class="muted">Struk belanja makanan<br>{{ $transaction->invoice_number }}</p>
    <div class="line"></div>
    <div class="row"><span>Tanggal</span><strong>{{ $transaction->transaction_date ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y H:i') : '-' }}</strong></div>
    <div class="line"></div>
    @foreach($transaction->items as $item)
        <div class="item">
            <strong>{{ $item->product_name }}</strong>
            <div class="row"><span>{{ $item->qty }} {{ $item->product_unit }} x Rp {{ number_format($item->selling_price,0,',','.') }}</span><span>Rp {{ number_format($item->subtotal,0,',','.') }}</span></div>
        </div>
    @endforeach
    <div class="line"></div>
    <div class="row total"><span>Total</span><span>Rp {{ number_format($transaction->total_price,0,',','.') }}</span></div>
    <div class="row"><span>Bayar</span><span>Rp {{ number_format($transaction->paid_amount,0,',','.') }}</span></div>
    <div class="row"><span>Kembali</span><span>Rp {{ number_format($transaction->change_amount,0,',','.') }}</span></div>
    <div class="line"></div>
    <p class="muted">Terima kasih sudah belanja. Stok aman, toko jalan.</p>
    <div class="btns"><button onclick="window.print()" class="btn">Print</button><a href="{{ route('pos.index') }}" class="btn secondary">Kasir</a></div>
</div>
</body>
</html>
