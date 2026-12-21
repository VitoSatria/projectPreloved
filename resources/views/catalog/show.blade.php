@extends('layouts.app')

@section('title', $listing->name . ' - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        {{-- Breadcrumb --}}
        <nav class="mb-4" aria-label="breadcrumb">

            <ol class="breadcrumb">

                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('catalog.index') }}">Catalog</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    {{ $listing->name }}
                </li>

            </ol>

        </nav>


        {{-- Notifications --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        <div class="row g-4 g-lg-5">

            {{-- Product Photo --}}
            <div class="col-lg-6">

                @if ($listing->image)

                    <img src="{{ asset('storage/' . $listing->image) }}"
                        alt="{{ $listing->name }}"
                        class="detail-product-image">

                @else

                    <div class="detail-product-image product-placeholder">
                        No Photo
                    </div>

                @endif

            </div>


            {{-- Product Information --}}
            <div class="col-lg-6">

                <div class="detail-product-info">

                    <p class="detail-category">
                        {{ $listing->category->name }}
                    </p>

                    <h1 class="detail-title">
                        {{ $listing->name }}
                    </h1>

                    <p class="detail-price">
                        Rp {{ number_format($listing->price, 0, ',', '.') }}
                    </p>

                    <hr class="my-4">


                    {{-- Product Specifications --}}
                    <div class="detail-specifications">

                        <div class="specification-row">

                            <span class="text-law-muted">Brand</span>

                            <span>{{ $listing->brand ?? '-' }}</span>

                        </div>

                        <div class="specification-row">

                            <span class="text-law-muted">Category</span>

                            <span>{{ $listing->category->name }}</span>

                        </div>

                        <div class="specification-row">

                            <span class="text-law-muted">Condition</span>

                            <span>
                                {{ ucfirst(str_replace('_', ' ', $listing->condition)) }}
                            </span>

                        </div>

                        <div class="specification-row">

                            <span class="text-law-muted">Availability</span>

                            <span class="status-badge status-active">
                                Available
                            </span>

                        </div>

                    </div>

                    <hr class="my-4">


                    {{-- Description --}}
                    <h3>Description</h3>

                    <p class="detail-description">
                        {{ $listing->description }}
                    </p>


                    {{-- Seller Information --}}
                    <div class="seller-card my-4">

                        <div class="seller-avatar">
                            {{ strtoupper(substr($listing->seller->username, 0, 1)) }}
                        </div>

                        <div>

                            <p class="text-law-muted small mb-1">
                                Sold by
                            </p>

                            <h5 class="mb-1">
                                {{ $listing->seller->name }}
                            </h5>

                            <p class="text-law-muted small mb-0">
                                {{ '@' . $listing->seller->username }}
                            </p>

                        </div>

                    </div>


                    {{-- Purchase Actions --}}
                    @auth

                        @if (auth()->user()->role === 'user')

                            @if (auth()->id() != $listing->seller_id)

                                <div class="d-grid gap-3">

                                    {{-- Buy Now --}}
                                    <form action="{{ route('checkout.index') }}"
                                        method="GET">

                                        <input type="hidden"
                                            name="source"
                                            value="buy_now">

                                        <input type="hidden"
                                            name="listing_id"
                                            value="{{ $listing->id }}">

                                        <button type="submit"
                                            class="btn btn-law-primary w-100">

                                            Buy Now

                                        </button>

                                    </form>


                                    {{-- Add to Cart --}}
                                    <form action="{{ route('cart.store', $listing) }}"
                                        method="POST">

                                        @csrf

                                        <button type="submit"
                                            class="btn btn-law-outline w-100">

                                            Add to Cart

                                        </button>

                                    </form>

                                </div>

                            @else

                                <div class="alert alert-secondary">

                                    This is your own listing.

                                    <a href="{{ route('my-listings.index') }}"
                                        class="alert-link">

                                        Manage Listings

                                    </a>

                                </div>

                            @endif

                        @endif

                    @else

                        <div class="guest-purchase-box">

                            <p class="mb-3">
                                Please login to purchase this item.
                            </p>

                            <div class="d-flex gap-2">

                                <a href="{{ route('login') }}"
                                    class="btn btn-law-primary flex-grow-1">

                                    Login

                                </a>

                                <a href="{{ route('register') }}"
                                    class="btn btn-law-outline flex-grow-1">

                                    Register

                                </a>

                            </div>

                        </div>

                    @endauth

                </div>

            </div>

        </div>

    </div>

</section>

@endsection