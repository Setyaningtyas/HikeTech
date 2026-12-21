<header class="navbar">
    <a class="logo" href="{{ route('home') }}" aria-label="HikeTech, beranda">Hike<span>Tech</span></a>

    <nav aria-label="Navigasi utama">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('products') }}">Produk</a>
        @auth
            @if (auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                <a href="{{ route('admin.dashboard') }}">Panel admin</a>
            @elseif (auth()->user()->hasStaffAccess())
                <a href="{{ route('staff.home') }}">Panel karyawan</a>
            @elseif (auth()->user()->role === \App\Models\User::ROLE_CUSTOMER)
                <a href="{{ route('orders.index') }}">Pesanan saya</a>
            @endif
        @endauth
    </nav>

    <div class="nav-actions">
        @if (! auth()->check() || auth()->user()->role === \App\Models\User::ROLE_CUSTOMER)
            <a class="nav-cart" href="{{ route('cart') }}">
                Keranjang
                @if (array_sum(session('cart', [])) > 0)
                    <span class="cart-count">{{ array_sum(session('cart', [])) }}</span>
                @endif
            </a>
        @endif
        @auth
            <span class="nav-user">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="login-btn" type="submit">Keluar</button>
            </form>
        @else
            <a class="login-btn" href="{{ route('login') }}">Masuk</a>
        @endauth
    </div>
</header>
