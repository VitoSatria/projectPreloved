<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Catalog - Lawasan</title>
</head>

<body>

    <h1>Lawasan Marketplace</h1>

    <a href="{{ route('home') }}">Back to Home</a>
    @auth
    @if (auth()->user()->role === 'user')
    <a href="{{ route('cart.index') }}">Shopping Cart</a>
    @endif
    @endauth
    <hr>

    <form action="{{ route('catalog.index') }}" method="GET">

        <!-- Search -->
        <input type="text"
            name="search"
            placeholder="Search products..."
            value="{{ request('search') }}">

        <!-- Category Filter -->
        <select name="category">
            <option value="">All Categories</option>

            @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(request('category')==$category->id)>
                {{ $category->name }}
            </option>
            @endforeach
        </select>

        <!-- Condition Filter -->
        <select name="condition">
            <option value="">All Conditions</option>

            <option value="like_new" @selected(request('condition')==='like_new' )>
                Like New
            </option>

            <option value="excellent" @selected(request('condition')==='excellent' )>
                Excellent
            </option>

            <option value="good" @selected(request('condition')==='good' )>
                Good
            </option>

            <option value="fair" @selected(request('condition')==='fair' )>
                Fair
            </option>

            <option value="poor" @selected(request('condition')==='poor' )>
                Poor
            </option>
        </select>

        <!-- Sorting -->
        <select name="sort">
            <option value="latest" @selected(request('sort', 'latest' )==='latest' )>
                Latest
            </option>

            <option value="oldest" @selected(request('sort')==='oldest' )>
                Oldest
            </option>

            <option value="price_asc" @selected(request('sort')==='price_asc' )>
                Lowest Price
            </option>

            <option value="price_desc" @selected(request('sort')==='price_desc' )>
                Highest Price
            </option>
        </select>

        <button type="submit">Apply</button>

        <a href="{{ route('catalog.index') }}">Reset</a>

    </form>
    <hr>

    {{-- Menampilkan daftar barang aktif --}}
    @forelse ($listings as $listing)

    <div>

        @if ($listing->image)
        <img src="{{ asset('storage/' . $listing->image) }}"
            width="150" alt="{{ $listing->name }}">
        @else
        <p>No Photo</p>
        @endif

        <h2>{{ $listing->name }}</h2>

        <p>Rp {{ number_format($listing->price, 0, ',', '.') }}</p>
        <p>Brand: {{ $listing->brand ?? '-' }}</p>
        <p>Category: {{ $listing->category->name }}</p>
        <p>Condition: {{ $listing->condition }}</p>
        <p>Seller: {{ $listing->seller->username }}</p>
        <a href="{{ route('catalog.show', $listing) }}">
            View Detail
        </a>

    </div>

    <hr>

    @empty

    <p>No products available.</p>

    @endforelse

    {{-- Navigasi halaman --}}
    {{ $listings->links() }}

</body>

</html>