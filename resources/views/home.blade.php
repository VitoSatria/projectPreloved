@extends('layouts.app')

@section('title', 'Lawasan - Every Piece Has a Story')

@section('content')

{{-- Hero Section --}}
<section class="law-hero-full"
    style="background-image: url('/images/hero-lawasan.jpg');">

    <div class="hero-overlay"></div>

    <div class="container hero-full-content">

        <p class="hero-eyebrow">
            THE ART OF PRELOVED
        </p>

        <h1 class="hero-title">
            Every piece<br>
            has a story.
        </h1>

        <p class="hero-description">
            Discover timeless pieces, embrace individuality,
            and give something meaningful a second life.
        </p>

        <div class="d-flex flex-wrap gap-3">

            <a href="{{ route('catalog.index') }}"
                class="btn btn-law-primary">
                Explore Collection
            </a>

            @guest

                <a href="{{ route('register') }}"
                    class="btn btn-hero-outline">
                    Join Lawasan
                </a>

            @else

                @if (auth()->user()->role === 'user')

                    <a href="{{ route('my-listings.create') }}"
                        class="btn btn-hero-outline">
                        Sell an Item
                    </a>

                @endif

            @endguest

        </div>

    </div>

</section>


{{-- Shop by Category --}}
<section class="section-padding">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="law-section-title">
                Shop by Category
            </h2>

        </div>

        <div class="row g-3 justify-content-center">

            @foreach ($categories as $category)

                <div class="col-6 col-md-4 col-lg-2">

                    <a href="{{ route('catalog.index', ['category' => $category->id]) }}"
                        class="category-card">

                        {{ $category->name }}

                    </a>

                </div>

            @endforeach

        </div>

    </div>

</section>


{{-- Latest Listings --}}
<section class="section-padding border-top">

    <div class="container">

        <div class="d-flex justify-content-between
            align-items-center mb-4">

            <h2 class="law-section-title mb-0">
                Latest Finds
            </h2>

            <a href="{{ route('catalog.index') }}"
                class="text-decoration-underline">

                View All &rarr;

            </a>

        </div>

        <div class="row g-4">

            @forelse ($listings as $listing)

                <div class="col-6 col-md-4 col-lg-3">

                    <a href="{{ route('catalog.show', $listing) }}"
                        class="product-card d-block">

                        @if ($listing->image)

                            <img src="{{ asset('storage/' . $listing->image) }}"
                                alt="{{ $listing->name }}"
                                class="product-image"
                                loading="lazy">

                        @else

                            <div class="product-image product-placeholder">
                                No Photo
                            </div>

                        @endif

                        <div class="pt-3">

                            <p class="product-meta mb-1">
                                {{ $listing->category->name }}
                            </p>

                            <h3 class="product-name mb-1">
                                {{ $listing->name }}
                            </h3>

                            <p class="product-meta mb-1">
                                {{ ucfirst(str_replace('_', ' ', $listing->condition)) }}
                            </p>

                            <p class="product-price">
                                Rp {{ number_format($listing->price, 0, ',', '.') }}
                            </p>

                        </div>

                    </a>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <p class="text-law-muted">
                        No products available at the moment.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</section>

@endsection