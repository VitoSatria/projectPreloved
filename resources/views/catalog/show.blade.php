<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $listing->name }} - Lawasan</title>
</head>

<body>

    <a href="{{ route('catalog.index') }}">Back to Catalog</a>

    <hr>

    {{-- Foto produk --}}
    @if ($listing->image)
    <img src="{{ asset('storage/' . $listing->image) }}"
        width="300" alt="{{ $listing->name }}">
    @else
    <p>No Photo</p>
    @endif

    {{-- Informasi produk --}}
    <h1>{{ $listing->name }}</h1>

    <h2>Rp {{ number_format($listing->price, 0, ',', '.') }}</h2>

    <p>Brand: {{ $listing->brand ?? '-' }}</p>
    <p>Category: {{ $listing->category->name }}</p>
    <p>Condition: {{ $listing->condition }}</p>
    <p>Status: Available</p>

    <h3>Description</h3>
    <p>{{ $listing->description }}</p>

    <hr>

    {{-- Informasi penjual --}}
    <h3>Seller Information</h3>

    <p>Name: {{ $listing->seller->name }}</p>
    <p>Username: {{ $listing->seller->username }}</p>

    <hr>

    {{-- Tombol pembelian --}}
    @auth

    @if (auth()->user()->role === 'user')

    @if (auth()->id() != $listing->seller_id)

    <form action="{{ route('cart.store', $listing) }}"
        method="POST">

        @csrf

        <button type="submit">Add to Cart</button>

    </form>

    {{-- Pembelian langsung --}}
    <form action="{{ route('checkout.index') }}" method="GET">

        <input type="hidden" name="source" value="buy_now">

        <input type="hidden" name="listing_id"
            value="{{ $listing->id }}">

        <button type="submit">Buy Now</button>

    </form>

    @else

    <p>This is your own listing.</p>

    @endif

    @endif

    @else

    <p>Please login to add this product to your cart.</p>

    <a href="{{ route('login') }}">Login</a>

    @endauth
</body>

</html>