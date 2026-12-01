
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Account') | Multiple Search Comparing</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <header class="navbar">
        <a class="brand" href="{{ url('/') }}">
            <span class="brand-icon">⌖</span>
            <span>Multiple Search Comparing</span>
        </a>

        <nav>
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ route('login') }}">Login</a>
            <a class="nav-button" href="{{ route('register') }}">Sign Up</a>
        </nav>
    </header>

    <main class="page">
        <section class="intro">
            <span class="eyebrow">SMARTER SHOPPING STARTS HERE</span>
            <h1>Find Better Products <span>Near You.</span></h1>
            <p>Search, compare, and discover great products from nearby stores.</p>

            <div class="feature">
                <span class="feature-icon">⌖</span>
                <div>
                    <strong>Location Based Search</strong>
                    <p>Find products from nearby stores.</p>
                </div>
            </div>

            <div class="feature">
                <span class="feature-icon">⇄</span>
                <div>
                    <strong>Compare Prices</strong>
                    <p>Compare prices and store ratings.</p>
                </div>
            </div>

            <div class="feature">
                <span class="feature-icon">★</span>
                <div>
                    <strong>Smart Recommendations</strong>
                    <p>Discover the best option for you.</p>
                </div>
            </div>
        </section>

        <section class="form-card">
            @yield('content')
        </section>
    </main>

    <footer class="footer">
        © {{ date('Y') }} Multiple Search Comparing
    </footer>
</body>
</html>
