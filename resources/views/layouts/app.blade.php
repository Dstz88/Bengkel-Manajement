<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko Rasa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --gr-bg: #FBF5A7;
            --gr-surface: #FFF9CF;
            --gr-card: #ffffff;
            --gr-sidebar: #FF97D0;
            --gr-sidebar-2: #FF62BB;
            --gr-text: #321626;
            --gr-muted: #806074;
            --gr-line: #f0c7df;
            --gr-primary: #FF62BB;
            --gr-primary-dark: #c92f88;
            --gr-green: #2f8f5b;
            --gr-red: #d94d3f;
            --gr-yellow: #FBF5A7;
            --gr-shadow: 0 24px 70px rgba(255, 98, 187, .16);
            --gr-radius: 24px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #FBF5A7 0%, #FF97D0 100%);
            color: var(--gr-text);
            font-family: 'Inter', system-ui, sans-serif;
        }

        a {
            text-decoration: none;
        }

        .gr-shell {
            display: flex;
            min-height: 100vh;
        }

        .gr-sidebar {
            width: 282px;
            min-width: 282px;
            padding: 24px 18px;
            color: #321626;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, .16), transparent 28%),
                linear-gradient(180deg, var(--gr-sidebar) 0%, var(--gr-sidebar-2) 100%);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .gr-brand {
            display: flex;
            gap: 14px;
            align-items: center;
            padding: 16px 14px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
            margin-bottom: 20px;
        }

        .gr-brand-logo {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            box-shadow: 0 16px 38px rgba(255, 98, 187, .28);
        }

        .gr-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .gr-brand small {
            display: block;
            color: rgba(50, 22, 38, .58);
            font-weight: 700;
            letter-spacing: .11em;
            text-transform: uppercase;
            font-size: 10px;
        }

        .gr-brand strong {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 19px;
            line-height: 1.05;
            color: #321626;
        }

        .gr-nav-label {
            margin: 22px 14px 8px;
            color: rgba(50, 22, 38, .42);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .gr-nav a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 14px;
            margin: 5px 0;
            border-radius: 16px;
            color: rgba(50, 22, 38, .72);
            font-weight: 700;
            transition: .2s ease;
        }

        .gr-nav a:hover,
        .gr-nav a.active {
            color: #fff;
            background: rgba(255, 151, 208, .6);
            transform: translateX(3px);
        }

        .gr-nav a.active {
            box-shadow: inset 4px 0 0 var(--gr-primary);
        }

        .gr-nav .ico {
            width: 24px;
            text-align: center;
        }

        .gr-sidebar-card {
            margin-top: 26px;
            padding: 16px;
            border-radius: 20px;
            background: rgba(255, 255, 255, .6);
            border: 1px solid rgba(255, 151, 208, .5);
        }

        .gr-sidebar-card small {
            color: rgba(50, 22, 38, .7);
            font-weight: 700;
        }

        .gr-sidebar-card p {
            margin: 6px 0 0;
            font-size: 13px;
            color: rgba(50, 22, 38, .85);
        }

        .gr-main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .gr-topbar {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            margin-bottom: 24px;
        }

        .gr-kicker {
            color: var(--gr-primary-dark);
            font-size: 12px;
            font-weight: 900;
            letter-spacing: .14em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .gr-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(28px, 4vw, 44px);
            font-weight: 800;
            letter-spacing: -.04em;
            margin: 0;
        }

        .gr-subtitle {
            color: var(--gr-muted);
            margin-top: 8px;
            max-width: 760px;
        }

        .gr-date-pill {
            border: 1px solid var(--gr-line);
            background: rgba(255, 255, 255, .72);
            border-radius: 999px;
            padding: 10px 15px;
            font-weight: 800;
            color: var(--gr-muted);
            white-space: nowrap;
        }

        .gr-card {
            background: rgba(255, 255, 255, .82);
            border: 1px solid rgba(226, 218, 203, .9);
            border-radius: var(--gr-radius);
            box-shadow: var(--gr-shadow);
            overflow: hidden;
        }

        .gr-card.pad {
            padding: 24px;
        }

        .gr-card-header {
            padding: 22px 24px;
            border-bottom: 1px solid var(--gr-line);
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .gr-card-title {
            margin: 0;
            font-weight: 900;
            font-size: 19px;
        }

        .gr-card-note {
            margin: 4px 0 0;
            color: var(--gr-muted);
            font-size: 14px;
        }

        .gr-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .gr-stat {
            padding: 22px;
            border-radius: var(--gr-radius);
            background: linear-gradient(180deg, #ffffff, #fffdf0);
            border: 1px solid var(--gr-line);
            box-shadow: var(--gr-shadow);
            position: relative;
            overflow: hidden;
        }

        .gr-stat:after {
            content: '';
            position: absolute;
            right: -30px;
            top: -30px;
            width: 110px;
            height: 110px;
            border-radius: 999px;
            background: rgba(255, 98, 187, .14);
        }

        .gr-stat small {
            color: var(--gr-muted);
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .gr-stat strong {
            display: block;
            margin-top: 10px;
            font-size: clamp(25px, 3vw, 38px);
            font-weight: 900;
            letter-spacing: -.04em;
        }

        .gr-stat span {
            color: var(--gr-muted);
            font-size: 13px;
        }

        .gr-btn {
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            border-radius: 14px;
            font-weight: 800;
            transition: .18s ease;
            cursor: pointer;
        }

        .gr-btn:hover {
            transform: translateY(-1px);
        }

        .gr-btn-primary {
            background: var(--gr-primary);
            color: #321626;
        }

        .gr-btn-dark {
            background: var(--gr-sidebar);
            color: #fff;
        }

        .gr-btn-soft {
            background: #f4eadb;
            color: var(--gr-text);
            border: 1px solid var(--gr-line);
        }

        .gr-btn-danger {
            background: rgba(217, 77, 63, .12);
            color: var(--gr-red);
            border: 1px solid rgba(217, 77, 63, .25);
        }

        .gr-btn-green {
            background: rgba(47, 143, 91, .12);
            color: var(--gr-green);
            border: 1px solid rgba(47, 143, 91, .25);
        }

        .gr-btn-sm {
            padding: 7px 10px;
            border-radius: 11px;
            font-size: 13px;
        }

        .gr-table-wrap {
            overflow-x: auto;
        }

        .gr-table {
            width: 100%;
            border-collapse: collapse;
        }

        .gr-table th {
            padding: 14px 18px;
            color: var(--gr-muted);
            background: #FFF9CF;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .gr-table td {
            padding: 16px 18px;
            border-top: 1px solid var(--gr-line);
            vertical-align: middle;
            color: #321626;
        }

        .gr-table tr:hover td {
            background: rgba(255, 98, 187, .05);
        }

        .gr-product-name {
            font-weight: 900;
            margin: 0;
        }

        .gr-muted {
            color: var(--gr-muted);
        }

        .gr-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 900;
            white-space: nowrap;
        }

        .gr-badge-green {
            background: rgba(47, 143, 91, .12);
            color: var(--gr-green);
        }

        .gr-badge-red {
            background: rgba(217, 77, 63, .12);
            color: var(--gr-red);
        }

        .gr-badge-yellow {
            background: rgba(247, 189, 63, .18);
            color: #91630c;
        }

        .gr-badge-neutral {
            background: #f8d7e5;
            color: #6d485d;
        }

        .gr-form-control,
        .form-control,
        .form-select {
            border: 1px solid var(--gr-line);
            border-radius: 14px;
            min-height: 46px;
            background-color: #fffdf0;
        }

        .form-label {
            font-weight: 800;
            color: #33202b;
        }

        .gr-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .gr-alert {
            border: 0;
            border-radius: 18px;
            padding: 14px 16px;
            font-weight: 700;
        }

        .alert-success {
            background: rgba(47, 143, 91, .13);
            color: var(--gr-green);
        }

        .alert-danger {
            background: rgba(217, 77, 63, .13);
            color: var(--gr-red);
        }

        .gr-empty {
            padding: 44px 24px;
            text-align: center;
            color: var(--gr-muted);
        }

        .gr-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .gr-money {
            font-weight: 900;
            color: #261622;
        }

        @media (max-width: 1000px) {
            .gr-shell {
                flex-direction: column;
            }

            .gr-sidebar {
                position: relative;
                width: 100%;
                min-width: 0;
                height: auto;
            }

            .gr-nav {
                display: flex;
                gap: 8px;
                overflow-x: auto;
                padding-bottom: 4px;
            }

            .gr-nav a {
                white-space: nowrap;
            }

            .gr-nav-label,
            .gr-sidebar-card {
                display: none;
            }

            .gr-main {
                padding: 20px;
            }

            .gr-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .gr-topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .gr-stat-grid,
            .gr-form-grid {
                grid-template-columns: 1fr;
            }

            .gr-main {
                padding: 16px;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="gr-shell">
        <aside class="gr-sidebar">
            <a class="gr-brand" href="{{ route('dashboard') }}">
                <div class="gr-brand-logo">
                    <img src="{{ asset('logo.jpg') }}" alt="Logo Toko Rasa">
                </div>
                <div>
                    <small>Wholesale POS</small>
                    <strong>Bengkel<br>Motor</strong>
                </div>
            </a>

            <div class="gr-nav-label">Operasional</div>
            <nav class="gr-nav">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><span
                        class="ico">📊</span> Dashboard</a>
                <a href="{{ route('pos.index') }}" class="{{ request()->routeIs('pos.*') ? 'active' : '' }}"><span
                        class="ico">🧾</span> Kasir Toko</a>
                <a href="{{ route('products.index') }}"
                    class="{{ request()->routeIs('products.*') ? 'active' : '' }}"><span class="ico">📦</span>
                    Produk</a>
                <a href="{{ route('categories.index') }}"
                    class="{{ request()->routeIs('categories.*') ? 'active' : '' }}"><span class="ico">🏷️</span>
                    Kategori</a>
                <a href="{{ route('restock.index') }}"
                    class="{{ request()->routeIs('restock.*') ? 'active' : '' }}"><span class="ico">🚚</span>
                    Restock</a>
                <a href="{{ route('inventory.index') }}"
                    class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}"><span class="ico">📋</span>
                    Inventory</a>
                <a href="{{ route('reports.index') }}"
                    class="{{ request()->routeIs('reports.*') || request()->routeIs('transactions.*') ? 'active' : '' }}"><span
                        class="ico">💹</span> Laporan</a>
            </nav>

            <div class="gr-sidebar-card">
                <small>Mode Bisnis</small>
                <p>Manajemen stok produk makanan: kardus, renceng, dus, pack, dan karton.</p>
            </div>
        </aside>

        <main class="gr-main">
            @if (session('success'))
            <div class="alert alert-success gr-alert">{{ session('success') }}</div>
            @endif
            @if (session('error'))
            <div class="alert alert-danger gr-alert">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>