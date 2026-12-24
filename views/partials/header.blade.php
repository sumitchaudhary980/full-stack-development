<header>
    <h1>My Shop</h1>
    <nav>
        <a href="products.php">Products</a>
        @if ($username)
            Hello, {{ $username }}
            <a href="logout.php">Logout</a>
        @else
            <a href="login.php">Login</a>
        @endif
    </nav>
</header>
