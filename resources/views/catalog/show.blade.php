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

</body>

</html>