<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawasan</title>
</head>

<body>

    <h1>Welcome to Lawasan</h1>

    <p>
        <a href="{{ route('catalog.index') }}">
            Browse Catalog
        </a>
    </p>

    {{-- Tampilan untuk pengguna yang sudah login --}}
    @auth

    <h2>Hello, {{ auth()->user()->name }}</h2>

    <p>Username: {{ auth()->user()->username }}</p>
    <p>Role: {{ auth()->user()->role }}</p>

    @if (auth()->user()->role === 'user')

    <p>
        <a href="{{ route('my-listings.index') }}">
            My Listings
        </a>
    </p>

    <p>
        <a href="{{ route('cart.index') }}">
            Shopping Cart
        </a>
    </p>

    <p>
        <a href="{{ route('orders.purchases') }}">
            My Purchases
        </a>
    </p>

    <p>
        <a href="{{ route('orders.sales') }}">
            My Sales
        </a>
    </p>

    @endif

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">Logout</button>
    </form>

    {{-- Tampilan untuk guest --}}
    @else

    <p>You are not logged in.</p>

    <a href="{{ route('login') }}">Login</a>
    <a href="{{ route('register') }}">Register</a>

    @endauth

</body>

</html>