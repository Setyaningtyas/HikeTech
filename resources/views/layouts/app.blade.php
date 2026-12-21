<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f7f3">
    <title>@yield('title', 'HikeTech — Teman Jelajahmu')</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Arial, Helvetica, sans-serif;
            color: #17231d;
            background: #f6f7f3;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-width: 320px; }
        a { color: inherit; }
        .site-header {
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 max(6vw, 24px);
            background: #fff;
            border-bottom: 1px solid #e8ebe5;
        }
        .brand { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; }
        .brand-mark {
            width: 38px; height: 38px; display: grid; place-items: center;
            border-radius: 12px; color: #fff; background: #205a43; font-size: 19px; font-weight: 800;
        }
        .brand-name { font-size: 20px; font-weight: 800; letter-spacing: -.5px; }
        .nav-actions { display: flex; align-items: center; gap: 22px; font-size: 14px; font-weight: 700; }
        .nav-actions a { text-decoration: none; }
        .nav-actions a:hover, .text-link:hover { color: #205a43; }
        .nav-user { color: #627068; font-weight: 500; }
        .button {
            display: inline-flex; justify-content: center; align-items: center; min-height: 48px;
            padding: 0 22px; border: 0; border-radius: 6px; background: #205a43;
            color: #fff; font: inherit; font-weight: 700; text-decoration: none; cursor: pointer;
            transition: background .15s ease, transform .15s ease;
        }
        .button:hover { background: #164632; transform: translateY(-1px); }
        .button-light { color: #205a43; background: #e7efe8; }
        .button-light:hover { color: #fff; background: #205a43; }
        .link-button {
            border: 0; padding: 0; color: #205a43; background: none;
            font: inherit; font-weight: 700; cursor: pointer;
        }
        .page-wrap { min-height: calc(100vh - 76px); }
        .auth-page {
            width: min(1050px, calc(100% - 40px)); min-height: 590px; margin: 54px auto;
            display: grid; grid-template-columns: 1fr 1fr; overflow: hidden;
            border: 1px solid #e6e9e3; border-radius: 12px; background: #fff;
            box-shadow: 0 18px 50px #263b2b0d;
        }
        .auth-story {
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 54px 48px; color: #fff;
            background:
                linear-gradient(90deg, #173b2eeF 0%, #173b2ea8 54%, #173b2e25 100%),
                url('/images/outdoor-hiking-boot.png') center / cover no-repeat,
                #205a43;
        }
        .story-tag { font-size: 12px; font-weight: 700; letter-spacing: 1.8px; text-transform: uppercase; color: #d3e2d1; }
        .auth-story h1 { max-width: 390px; margin: 24px 0 16px; font-size: clamp(32px, 4vw, 46px); line-height: 1.1; letter-spacing: -1.3px; }
        .auth-story p { max-width: 365px; color: #e1e9df; font-size: 16px; line-height: 1.7; }
        .story-foot { color: #d3e2d1; font-size: 13px; }
        .auth-form { width: min(100%, 430px); align-self: center; justify-self: center; padding: 48px 42px; }
        .auth-form h2 { margin: 0 0 8px; font-size: 28px; letter-spacing: -.6px; }
        .form-intro { margin: 0 0 30px; color: #657169; font-size: 14px; line-height: 1.6; }
        .field { margin-bottom: 18px; }
        .field label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 700; }
        .field input {
            width: 100%; height: 48px; padding: 0 13px; border: 1px solid #cfd6cf;
            border-radius: 5px; color: #17231d; background: #fff; font: inherit; font-size: 14px;
        }
        .password-control { position: relative; }
        .password-control input { padding-right: 54px; }
        .toggle-password {
            position: absolute; top: 50%; right: 12px; transform: translateY(-50%);
            display: grid; width: 34px; height: 34px; place-items: center;
            padding: 6px; border: 0; border-radius: 5px; color: #205a43;
            background: transparent; cursor: pointer;
        }
        .toggle-password:hover { background: #e7efe8; }
        .toggle-password:focus-visible { outline: 2px solid #205a43; outline-offset: 2px; }
        .toggle-password svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.8; }
        .toggle-password .eye-off-icon { display: none; }
        .toggle-password[aria-pressed="true"] .eye-icon { display: none; }
        .toggle-password[aria-pressed="true"] .eye-off-icon { display: block; }
        .field input:focus { outline: 3px solid #205a4324; border-color: #205a43; }
        .field-error { margin: 7px 0 0; color: #a52e28; font-size: 12px; }
        .form-error { margin-bottom: 18px; padding: 12px; border-radius: 5px; color: #8e2924; background: #fff0ef; font-size: 13px; }
        .form-success { margin-bottom: 18px; padding: 12px; border-radius: 5px; color: #205a43; background: #e7efe8; font-size: 13px; }
        .auth-form .button { width: 100%; margin-top: 6px; }
        .form-switch { margin: 24px 0 0; color: #657169; font-size: 14px; text-align: center; }
        .forgot-link { display: block; margin: -4px 0 18px; font-size: 13px; text-align: right; }
        .text-link { color: #205a43; font-weight: 700; text-decoration: none; }
        .home-hero {
            width: min(1120px, calc(100% - 40px)); min-height: 520px; margin: 58px auto;
            padding: clamp(34px, 8vw, 84px); display: flex; align-items: center;
            border-radius: 14px; color: #fff;
            background:
                radial-gradient(ellipse at 78% 24%, #a9bd8f66, transparent 26%),
                radial-gradient(ellipse at 91% 87%, #758d5d99, transparent 35%),
                linear-gradient(125deg, #173b2e 10%, #285b42 62%, #607a51);
        }
        .hero-copy { max-width: 620px; }
        .hero-copy .story-tag { display: inline-block; margin-bottom: 18px; }
        .hero-copy h1 { margin: 0 0 18px; font-size: clamp(38px, 6vw, 66px); line-height: 1.02; letter-spacing: -2px; }
        .hero-copy p { max-width: 500px; margin: 0 0 28px; color: #e1e9df; font-size: 17px; line-height: 1.7; }
        .hero-copy .button { color: #173b2e; background: #fff; }
        .hero-copy .button:hover { color: #fff; background: #164632; }
        .welcome-note { margin: -32px auto 50px; color: #627068; text-align: center; }
        .staff-area { width: min(1120px, calc(100% - 40px)); margin: 40px auto; }
        .staff-heading { margin: 0 0 8px; font-size: clamp(28px, 4vw, 38px); }
        .staff-description { margin: 0 0 24px; color: #657169; line-height: 1.6; }
        .staff-nav { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 24px; }
        .staff-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px; }
        .staff-card { padding: 24px; border: 1px solid #e1e6df; border-radius: 9px; background: #fff; }
        .staff-card h2 { margin: 0 0 12px; font-size: 20px; }
        .staff-stat { margin: 4px 0; color: #657169; font-size: 14px; }
        .staff-stat strong { color: #17231d; font-size: 28px; }
        .staff-table-wrap { overflow-x: auto; margin: 20px 0; }
        .staff-table { width: 100%; border-collapse: collapse; background: #fff; }
        .staff-table th, .staff-table td { padding: 13px 15px; border-bottom: 1px solid #e7ebe5; text-align: left; vertical-align: middle; }
        .staff-table th { color: #627068; font-size: 12px; text-transform: uppercase; }
        .staff-table td { font-size: 14px; }
        .staff-table form { display: flex; gap: 8px; align-items: center; }
        .staff-table input, .staff-area input, .staff-area select, .staff-area textarea {
            max-width: 100%; min-height: 42px; padding: 8px 11px; border: 1px solid #cfd6cf;
            border-radius: 5px; font: inherit;
        }
        .staff-area textarea { width: 100%; min-height: 100px; }
        .staff-area .button { min-height: 40px; padding: 0 14px; font-size: 13px; }
        .staff-form { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .staff-form .field { margin: 0; }
        .staff-form .field-full { grid-column: 1 / -1; }
        .staff-status { display: inline-block; padding: 5px 9px; border-radius: 20px; color: #205a43; background: #e7efe8; font-size: 12px; font-weight: 700; }
        .staff-status-blocked { color: #8e2924; background: #fff0ef; }
        .staff-message { margin-bottom: 20px; }
        .dashboard-filter { display: flex; flex-wrap: wrap; align-items: end; gap: 12px; margin: 20px 0; padding: 18px; border: 1px solid #e1e6df; border-radius: 9px; background: #fff; }
        .dashboard-filter .field { margin: 0; }
        .dashboard-filter input, .dashboard-filter select { min-height: 42px; padding: 8px 11px; border: 1px solid #cfd6cf; border-radius: 5px; font: inherit; }
        .shop-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px; }
        .product-image { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 7px; background: #e7efe8; }
        .product-image-placeholder { display: grid; place-items: center; color: #536e5b; font-size: 13px; }
        .product-thumb { width: 64px; height: 54px; object-fit: cover; border-radius: 5px; background: #e7efe8; }
        .shop-price { margin: 8px 0; color: #205a43; font-size: 19px; font-weight: 800; }
        .shop-stock { color: #657169; font-size: 13px; }
        .shop-card form { display: flex; gap: 8px; align-items: center; margin-top: 14px; }
        .shop-card input[type="number"] { width: 74px; }
        .shop-total { display: flex; justify-content: space-between; gap: 14px; padding: 16px 0; font-size: 17px; font-weight: 800; }
        .shop-address { width: 100%; min-height: 110px; padding: 12px; border: 1px solid #cfd6cf; border-radius: 5px; font: inherit; }
        .order-status { display: inline-block; padding: 5px 9px; border-radius: 20px; color: #76520a; background: #f9f0cc; font-size: 12px; font-weight: 700; }
        .order-status-paid { color: #205a43; background: #e7efe8; }
        footer { padding: 24px; color: #79837b; font-size: 12px; text-align: center; }
        @media (max-width: 720px) {
            .site-header { height: 66px; padding: 0 18px; }
            .brand-name { font-size: 18px; }
            .nav-actions { gap: 13px; font-size: 13px; }
            .nav-user { display: none; }
            .auth-page { grid-template-columns: 1fr; margin: 24px auto; }
            .auth-story { min-height: 225px; padding: 28px; }
            .auth-story h1 { margin: 14px 0 8px; font-size: 31px; }
            .auth-story p { margin: 0; font-size: 14px; }
            .story-foot { display: none; }
            .auth-form { padding: 34px 26px; }
            .home-hero { min-height: 470px; margin: 24px auto; padding: 30px; }
            .hero-copy h1 { font-size: 43px; }
            .staff-form { grid-template-columns: 1fr; }
            .staff-form .field-full { grid-column: auto; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}" aria-label="HikeTech, beranda">
            <span class="brand-mark" aria-hidden="true">H</span>
            <span class="brand-name">HikeTech</span>
        </a>
        <nav class="nav-actions" aria-label="Navigasi akun">
            <a href="{{ route('products') }}">Produk</a>
            @auth
                <span class="nav-user">Halo, {{ auth()->user()->name }}</span>
                @if (auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                    <a href="{{ route('admin.dashboard') }}">Dashboard admin</a>
                @elseif (auth()->user()->role === \App\Models\User::ROLE_EMPLOYEE)
                    <a href="{{ route('staff.home') }}">Panel karyawan</a>
                    <a href="{{ route('staff.profile.edit') }}">Profil</a>
                @else
                    <a href="{{ route('cart') }}">Keranjang ({{ array_sum(session('cart', [])) }})</a>
                    <a href="{{ route('orders.index') }}">Pesanan saya</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="link-button" type="submit">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a class="button" href="{{ route('register') }}">Buat akun</a>
            @endauth
        </nav>
    </header>
    <main class="page-wrap">
        @yield('content')
    </main>
    <footer>HikeTech · Teman untuk setiap langkah di alam terbuka.</footer>
    <script>
        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-password-toggle]');

            if (!button) return;

            const input = document.getElementById(button.dataset.passwordToggle);

            if (!input) return;

            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(reveal));
            button.setAttribute('aria-label', reveal ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            button.setAttribute('title', reveal ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    </script>
</body>
</html>
