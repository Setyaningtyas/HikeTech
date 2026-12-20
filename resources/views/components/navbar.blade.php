
<header class="navbar">
    <div class="logo">
        HIKE<span>TECT</span>
    </div>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('products') }}">Products</a>
        <a href="#about">About</a>
    </nav>

    <div class="nav-actions">
        <a href="{{ route('cart') }}">Cart</a>
        <a href="{{ route('login') }}" class="login-btn">
            Login
        </a>
    </div>
</header>
