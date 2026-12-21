@extends('layouts.app')

@section('title', 'Catalog - Lawasan')

@section('content')

<section class="section-padding law-catalog">

    <div class="container">

        {{-- Catalog Heading --}}
        <div class="text-center mb-5">

            <h1 class="catalog-title">
                The Collection
            </h1>

            <p class="text-law-muted">
                Discover timeless preloved pieces.
            </p>

        </div>


        {{-- Search and Filter --}}
        <form action="{{ route('catalog.index') }}"
            method="GET"
            class="catalog-filter mb-4">

            <div class="row g-3 align-items-end">

                {{-- Search --}}
                <div class="col-12 col-lg-4">

                    <label for="search" class="form-label">
                        Search
                    </label>

                    <input type="text"
                        id="search"
                        name="search"
                        class="form-control"
                        placeholder="Search products..."
                        value="{{ request('search') }}">

                </div>


                {{-- Category --}}
                <div class="col-6 col-lg-2">

                    <label for="category" class="form-label">
                        Category
                    </label>

                    <select name="category"
                        id="category"
                        class="form-select">

                        <option value="">All Categories</option>

                        @foreach ($categories as $category)

                            <option value="{{ $category->id }}"
                                @selected(request('category') == $category->id)>

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Condition --}}
                <div class="col-6 col-lg-2">

                    <label for="condition" class="form-label">
                        Condition
                    </label>

                    <select name="condition"
                        id="condition"
                        class="form-select">

                        <option value="">All Conditions</option>

                        @foreach (['like_new', 'excellent', 'good', 'fair', 'poor'] as $condition)

                            <option value="{{ $condition }}"
                                @selected(request('condition') === $condition)>

                                {{ ucwords(str_replace('_', ' ', $condition)) }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Sorting --}}
                <div class="col-12 col-lg-2">

                    <label for="sort" class="form-label">
                        Sort by
                    </label>

                    <select name="sort"
                        id="sort"
                        class="form-select">

                        <option value="latest"
                            @selected(request('sort', 'latest') === 'latest')>
                            Latest
                        </option>

                        <option value="oldest"
                            @selected(request('sort') === 'oldest')>
                            Oldest
                        </option>

                        <option value="price_asc"
                            @selected(request('sort') === 'price_asc')>
                            Lowest Price
                        </option>

                        <option value="price_desc"
                            @selected(request('sort') === 'price_desc')>
                            Highest Price
                        </option>

                    </select>

                </div>


                {{-- Filter Buttons --}}
                <div class="col-12 col-lg-2">

                    <div class="d-flex align-items-center gap-3">

                        <button type="submit"
                            class="btn btn-law-primary flex-grow-1">

                            Apply

                        </button>

                        <a href="{{ route('catalog.index') }}"
                            class="catalog-reset">

                            Reset

                        </a>

                    </div>

                </div>

            </div>

        </form>


        {{-- Product Count --}}
        <div class="catalog-result-bar">

            <p class="text-law-muted mb-0">

                {{ $listings->total() }}
                {{ $listings->total() === 1 ? 'product' : 'products' }} found

            </p>

            @if ($listings->count() > 0)

                <p class="text-law-muted small mb-0">

                    Showing {{ $listings->firstItem() }}
                    - {{ $listings->lastItem() }}

                </p>

            @endif

        </div>


        {{-- Product Grid --}}
        <div class="row g-3 g-md-4">

            @forelse ($listings as $listing)

                <div class="col-6 col-lg-3">

                    <article class="catalog-product-card h-100">

                        {{-- Product Image --}}
                        <a href="{{ route('catalog.show', $listing) }}"
                            class="catalog-image-wrapper">

                            @if ($listing->image)

                                <img src="{{ asset('storage/' . $listing->image) }}"
                                    alt="{{ $listing->name }}"
                                    class="catalog-product-image img-fluid"
                                    loading="lazy">

                            @else

                                <div class="catalog-product-image product-placeholder">

                                    No Photo

                                </div>

                            @endif

                            {{-- Condition Badge --}}
                            <span class="catalog-condition condition-{{ $listing->condition }}">

                                {{ ucwords(str_replace('_', ' ', $listing->condition)) }}

                            </span>

                        </a>


                        {{-- Product Information --}}
                        <div class="catalog-product-body">

                            <p class="catalog-product-category">

                                {{ $listing->category->name }}

                            </p>

                            <a href="{{ route('catalog.show', $listing) }}">

                                <h2 class="catalog-product-name">

                                    {{ $listing->name }}

                                </h2>

                            </a>

                            <p class="catalog-product-brand">

                                {{ $listing->brand ?? '-' }}

                            </p>

                            <p class="catalog-product-price">

                                Rp {{ number_format($listing->price, 0, ',', '.') }}

                            </p>

                            <p class="catalog-product-seller">

                                Seller: {{ $listing->seller->username }}

                            </p>


                            {{-- Detail Button --}}
                            <a href="{{ route('catalog.show', $listing) }}"
                                class="btn btn-law-outline w-100 catalog-detail-button">

                                View Detail &rarr;

                            </a>

                        </div>

                    </article>

                </div>

            @empty

                <div class="col-12">

                    <div class="catalog-empty text-center">

                        <h2>No products found.</h2>

                        <p class="text-law-muted">
                            Try adjusting your search or filters.
                        </p>

                        <a href="{{ route('catalog.index') }}"
                            class="btn btn-law-primary">

                            Browse All Products

                        </a>

                    </div>

                </div>

            @endforelse

        </div>


        {{-- Pagination --}}
        <div class="catalog-pagination mt-5">

            {{ $listings->withQueryString()->links('pagination::bootstrap-5') }}

        </div>

    </div>

</section>

@endsection