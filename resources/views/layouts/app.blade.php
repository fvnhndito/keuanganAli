<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sistem Keuangan UNISSULA' }}</title>
    <style>
        :root {
            --bg: #eef4f6;
            --card: #ffffff;
            --line: #d6e0eb;
            --text: #152a3c;
            --muted: #566f86;
            --primary: #e0c200;
            --primary-2: #f2d500;
            --primary-soft: #fff7d4;
            --primary-strong: #d4b400;
            --danger: #b42318;
            --sidebar-bg: linear-gradient(180deg, #111111 0%, #1b1b1b 45%, #232323 100%);
            --sidebar-border: rgba(255, 227, 92, 0.14);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Avenir Next", "Nunito Sans", "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at 8% -6%, rgba(242, 213, 0, 0.12), transparent 28%),
                radial-gradient(circle at 95% 0%, rgba(255, 220, 61, 0.1), transparent 30%),
                linear-gradient(180deg, #f8f8f6 0%, #eef0ee 65%);
            color: var(--text);
        }
        .container { max-width: 1280px; margin: 0 auto; padding: 16px; }
        .main-content { margin-top: 0; }
        .app-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr);
        }
        .sidebar {
            position: sticky;
            top: 0;
            align-self: start;
            min-height: 100vh;
            padding: 18px;
            background: var(--sidebar-bg);
            color: #f7fbff;
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            gap: 18px;
            box-shadow: 18px 0 36px -30px rgba(6, 18, 29, 0.85);
            overflow: hidden;
        }
        .sidebar::after {
            content: "";
            position: absolute;
            inset: auto -120px -120px auto;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(242, 213, 0, 0.12), rgba(242, 213, 0, 0));
            pointer-events: none;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 12px 10px;
            border: 1px solid var(--sidebar-border);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(10px);
        }
        .sidebar-logo {
            width: 92px;
            height: 92px;
            flex: 0 0 92px;
            border-radius: 50%;
            overflow: hidden;
            background: #0d0d0d;
            border: 1px solid rgba(242, 213, 0, 0.55);
            box-shadow: 0 16px 26px -20px rgba(0, 0, 0, 0.95);
        }
        .sidebar-logo img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
        }
        .sidebar-brand-text strong {
            display: block;
            font-size: 15px;
            line-height: 1.2;
        }
        .sidebar-brand-text span {
            display: block;
            font-size: 12px;
            color: rgba(247, 251, 255, 0.74);
            margin-top: 3px;
        }
        .sidebar-section-title {
            margin: 6px 0 8px;
            font-size: 11px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255, 227, 92, 0.58);
        }
        .sidebar-nav {
            display: grid;
            gap: 6px;
        }
        .sidebar-nav a,
        .sidebar-nav button,
        .sidebar-nav form {
            width: 100%;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border-radius: 14px;
            color: rgba(247, 251, 255, 0.9);
            text-decoration: none;
            border: 1px solid transparent;
            transition: all 160ms ease;
            font-size: 14px;
            font-weight: 600;
        }
        .sidebar-link:hover {
            background: rgba(242, 213, 0, 0.08);
            border-color: rgba(242, 213, 0, 0.12);
            transform: translateX(2px);
        }
        .sidebar-link.active {
            background: rgba(242, 213, 0, 0.16);
            color: #fff;
            box-shadow: inset 0 0 0 1px rgba(242, 213, 0, 0.18);
        }
        .sidebar-link small {
            margin-left: auto;
            color: rgba(247, 251, 255, 0.65);
            font-size: 12px;
        }
        .sidebar-footer {
            margin-top: auto;
            padding: 12px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--sidebar-border);
        }
        .sidebar-footer .muted {
            color: rgba(247, 251, 255, 0.72);
        }
        .sidebar-footer-actions {
            display: grid;
            gap: 8px;
            margin-top: 12px;
        }
        .sidebar-footer-actions .btn-link,
        .sidebar-footer-actions .btn-outline {
            width: 100%;
            justify-content: center;
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.16);
        }
        .sidebar-footer-actions .btn-link:hover,
        .sidebar-footer-actions .btn-outline:hover {
            background: rgba(255, 255, 255, 0.12);
            box-shadow: none;
        }
        .content-shell {
            min-width: 0;
            padding: 18px;
        }
        .topbar {
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(214, 224, 235, 0.9);
            border-radius: 22px;
            position: sticky;
            top: 18px;
            backdrop-filter: blur(12px);
            z-index: 35;
            box-shadow: 0 14px 32px -28px rgba(17, 37, 55, 0.75);
        }
        .topbar-inner {
            display: flex;
            gap: 14px;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
        }
        .topbar-brand {
            display: grid;
            gap: 2px;
        }
        .topbar-brand strong {
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #7f6600;
        }
        .topbar-brand span {
            font-size: 14px;
            color: var(--muted);
        }
        .topbar-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            justify-content: flex-end;
        }
        .user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid var(--line);
            background: #fff;
            border-radius: 999px;
            padding: 6px 10px 6px 6px;
            font-size: 13px;
            font-weight: 700;
        }
        .avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-2) 100%);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
        }
        .mobile-sidebar-summary { display: none; }
        .btn-link {
            border: 1px solid var(--line);
            background: linear-gradient(180deg, #ffffff, #f7f7f3);
            color: var(--text);
            border-radius: 999px;
            padding: 8px 12px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 160ms ease;
        }
        nav a:hover, .btn-link:hover {
            border-color: #a9c7dc;
            transform: translateY(-1px);
            box-shadow: 0 8px 16px -14px rgba(16, 38, 60, 0.9);
        }
        .brand { font-weight: 800; font-size: 17px; margin-right: 10px; letter-spacing: 0.01em; }
        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 16px;
            box-shadow: 0 18px 32px -30px rgba(20, 42, 60, 0.7);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
        }
        .section-gap { margin-bottom: 16px; }
        .stat {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 14px;
            background:
                linear-gradient(180deg, #ffffff, #fbfdff);
            box-shadow: 0 12px 24px -26px rgba(16, 38, 60, 0.9);
        }
        .stat small { color: var(--muted); display: block; margin-bottom: 4px; }
        .stat strong { font-size: 22px; letter-spacing: 0.01em; }
        h1, h2, h3 { margin: 0 0 12px; letter-spacing: -0.01em; }
        h1 { font-size: clamp(1.25rem, 2.6vw, 1.9rem); }
        h2 { font-size: clamp(1.1rem, 2.1vw, 1.45rem); }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
            margin-bottom: 12px;
        }
        label { display: block; margin-bottom: 6px; font-size: 13px; color: var(--muted); font-weight: 700; }
        input, select, textarea {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px;
            font-size: 14px;
            background: #fff;
            transition: border-color 160ms ease, box-shadow 160ms ease;
        }
        textarea { min-height: 90px; }
        button, .btn {
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #f2d500 0%, #d4b400 100%);
            color: #fff;
            padding: 10px 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            font-weight: 700;
            transition: transform 160ms ease, box-shadow 160ms ease;
        }
        button:hover, .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 20px -14px rgba(15, 111, 148, 0.95);
        }
        .btn-outline {
            background: #fff;
            color: var(--text);
            border: 1px solid var(--line);
            font-weight: 600;
        }
        .btn-danger {
            background: linear-gradient(145deg, #cf3f2f, var(--danger));
            color: #fff;
        }
        .title-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            gap: 10px;
            flex-wrap: wrap;
        }
        .title-row h1, .title-row h2, .title-row h3 { margin-bottom: 0; }
        .mb-md { margin-bottom: 12px; }
        .pagination-wrap { margin-top: 14px; }
        .filters-inline { margin-bottom: 12px; }
        .max-w-sm { max-width: 320px; }
        .auth-card-sm { max-width: 440px; margin: 42px auto; }
        .auth-card-md { max-width: 640px; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            overflow: hidden;
        }
        th, td {
            border-bottom: 1px solid var(--line);
            text-align: left;
            padding: 10px 8px;
            vertical-align: top;
        }
        thead th {
            font-size: 12px;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: #4e647a;
            background: #f8fbfd;
        }
        tbody tr:hover { background: #f9fbfe; }
        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .text-danger { color: var(--danger); font-size: 13px; }
        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 12px;
            border: 1px solid;
            font-size: 14px;
        }
        .alert ul {
            margin: 8px 0 0;
            padding-left: 18px;
            list-style: disc;
        }
        .alert li { margin-bottom: 4px; }
        .alert-success { background: #ecfdf3; border-color: #a6f4c5; color: #065f46; }
        .alert-error { background: #fff1f2; border-color: #fecdd3; color: #9f1239; }
        .muted { color: var(--muted); }
        .text-right { text-align: right; }
        .inline { display: inline; }
        .page-intro {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }
        .page-intro h1 { margin-bottom: 4px; }
        .page-kicker {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            background: #eef8f6;
            color: #0f6f94;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .page-shell {
            display: grid;
            gap: 16px;
        }
        .page-hero {
            position: relative;
            overflow: hidden;
            border: 1px solid #cfe4df;
            background:
                radial-gradient(circle at 10% 20%, rgba(15, 123, 108, 0.2), transparent 52%),
                linear-gradient(135deg, #f5fbfa 0%, #eefaf7 100%);
            animation: float-in 240ms ease-out;
        }
        .page-hero::after {
            content: "";
            position: absolute;
            right: -70px;
            bottom: -70px;
            width: 210px;
            height: 210px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(15, 123, 108, 0.2), rgba(15, 123, 108, 0));
        }
        .eyebrow {
            margin: 0 0 8px;
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            border: 1px solid #bde1d8;
            background: #ffffffb8;
            font-size: 12px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #0a6156;
            font-weight: 700;
        }
        .hero-copy {
            margin: 0;
            max-width: 720px;
            position: relative;
            z-index: 1;
        }
        .form-card {
            border-color: #d6e3f0;
            box-shadow: 0 12px 26px -24px rgba(16, 38, 60, 0.55);
            animation: float-in 300ms ease-out;
        }
        .stack-lg {
            display: grid;
            gap: 14px;
        }
        .field-note {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: var(--muted);
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #d4b400;
            box-shadow: 0 0 0 3px rgba(242, 213, 0, 0.16);
        }
        .form-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            padding-top: 8px;
        }

        [aria-label="Pagination Navigation"] {
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 8px 10px;
            background: #fbfdff;
        }
        [aria-label="Pagination Navigation"] span,
        [aria-label="Pagination Navigation"] a {
            font-size: 13px;
        }

        @keyframes float-in {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @media (max-width: 768px) {
            .app-shell { grid-template-columns: 1fr; }
            .sidebar {
                position: relative;
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid var(--sidebar-border);
                border-radius: 0 0 26px 26px;
            }
            .sidebar-footer { margin-top: 0; }
            .content-shell { padding: 14px; }
            .topbar { top: 14px; border-radius: 18px; }
            .topbar-inner { flex-direction: column; align-items: stretch; }
            .topbar-actions { justify-content: flex-start; }
            .page-hero::after { display: none; }
            .title-row { align-items: flex-start; }
        }
    </style>
</head>
<body>
@auth
    <div class="app-shell">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-logo">
                    <img src="{{ asset('images/unissula-logo.svg') }}" alt="Logo UNISSULA">
                </div>
                <div class="sidebar-brand-text">
                    <strong>Keuangan UNISSULA</strong>
                    <span>Universitas Islam Sultan Agung</span>
                </div>
            </div>

            <div>
                <div class="sidebar-section-title">Menu Utama</div>
                <nav class="sidebar-nav">
                    <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="sidebar-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">Transaksi</a>
                    <a class="sidebar-link {{ request()->routeIs('reports.monthly') ? 'active' : '' }}" href="{{ route('reports.monthly') }}">Laporan Bulanan</a>
                </nav>
            </div>

            <div>
                <div class="sidebar-section-title">Manajemen</div>
                <nav class="sidebar-nav">
                    @if(in_array(auth()->user()->role, ['admin_sistem', 'bendahara']))
                        <a class="sidebar-link {{ request()->routeIs('cash-accounts.*') ? 'active' : '' }}" href="{{ route('cash-accounts.index') }}">Akun Kas</a>
                        <a class="sidebar-link {{ request()->routeIs('transaction-categories.*') ? 'active' : '' }}" href="{{ route('transaction-categories.index') }}">Kategori</a>
                        <a class="sidebar-link {{ request()->routeIs('opening-balances.*') ? 'active' : '' }}" href="{{ route('opening-balances.index') }}">Saldo Awal</a>
                    @endif
                    @if(auth()->user()->role === 'admin_sistem')
                        <a class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Pengguna</a>
                    @endif
                    <a class="sidebar-link {{ request()->routeIs('password.edit') ? 'active' : '' }}" href="{{ route('password.edit') }}">Ubah Kata Sandi</a>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="muted" style="font-size:12px; text-transform:uppercase; letter-spacing:0.08em;">Akses Kampus</div>
                <div style="font-weight:800; margin-top:4px;">{{ auth()->user()->name }}</div>
                <div class="muted" style="font-size:13px; margin-top:2px;">{{ str_replace('_', ' ', auth()->user()->role) }}</div>
                <div class="sidebar-footer-actions">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline">Buka Dashboard</a>
                </div>
            </div>
        </aside>

        <div class="content-shell">
            <header class="topbar">
                <div class="topbar-inner">
                    <div class="topbar-brand">
                        <strong>{{ $title ?? 'Keuangan' }}</strong>
                        <span>Sistem administrasi keuangan kampus</span>
                    </div>
                    <div class="topbar-actions">
                        <div class="user-chip">
                            <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span>{{ auth()->user()->name }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="btn-link">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="container main-content">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>
@endauth

@guest
    <main class="container main-content">
        @include('partials.alerts')
        @yield('content')
    </main>
@endguest
</body>
</html>
