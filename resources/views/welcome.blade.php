<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Rasa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800;900&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body{margin:0;min-height:100vh;font-family:Inter,sans-serif;background:linear-gradient(135deg,#f8f2e7,#eaf3e8);color:#17231b;display:grid;place-items:center;padding:24px}.hero{max-width:1100px;display:grid;grid-template-columns:1.1fr .9fr;gap:28px;align-items:center}.panel{background:rgba(255,255,255,.78);border:1px solid #e2dacb;border-radius:32px;padding:42px;box-shadow:0 24px 70px rgba(31,49,37,.12)}.kicker{color:#c96f1d;font-size:12px;font-weight:900;letter-spacing:.16em;text-transform:uppercase}h1{font-family:'Plus Jakarta Sans',sans-serif;font-size:clamp(42px,7vw,76px);line-height:.95;letter-spacing:-.06em;margin:12px 0}p{color:#667166;font-size:18px;line-height:1.7}.btn{display:inline-block;margin-top:18px;background:#ef8f2f;color:#17231b;padding:14px 20px;border-radius:16px;text-decoration:none;font-weight:900}.side{background:#163023;color:#fff;border-radius:32px;padding:32px}.metric{padding:20px;border-bottom:1px solid rgba(255,255,255,.14)}.metric strong{display:block;font-size:34px}.metric span{color:rgba(255,255,255,.65)}@media(max-width:800px){.hero{grid-template-columns:1fr}.panel{padding:28px}}
    </style>
</head>
<body>
    <main class="hero">
        <section class="panel">
            <div class="kicker">Wholesale Food Management</div>
            <h1>Toko Rasa</h1>
            <p>Sistem CRUD untuk mengelola produk makanan: mie instan, kopi sachet, snack, stok, restock, kasir, dan laporan penjualan.</p>
            <a href="{{ route('dashboard') }}" class="btn">Masuk Dashboard</a>
        </section>
        <aside class="side">
            <div class="metric"><strong>CRUD</strong><span>Produk, kategori, stok, transaksi</span></div>
            <div class="metric"><strong>POS</strong><span>Kasir cepat untuk transaksi</span></div>
            <div class="metric"><strong>Report</strong><span>Omzet, profit, dan closing harian</span></div>
        </aside>
    </main>
</body>
</html>
