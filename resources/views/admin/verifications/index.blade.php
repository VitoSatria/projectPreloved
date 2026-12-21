@extends('layouts.app')

@section('title', 'Listing Verification - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        {{-- Back Navigation --}}
        <div class="mb-4">

            <a href="{{ route('admin.dashboard') }}">
                &larr; Back to Dashboard
            </a>

        </div>


        {{-- Page Heading --}}
        <div class="mb-5">

            <h1 class="catalog-title">
                Listing Verification
            </h1>

            <p class="text-law-muted">

                Review submitted listings before they
                appear in the marketplace.

            </p>

        </div>


        {{-- Notifications --}}
        @if (session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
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


        {{-- Verification Panel --}}
        <div class="admin-table-panel">

            <div class="admin-table-header">

                <h2 class="mb-0">
                    Pending Listings
                </h2>

                <span class="status-badge status-pending">

                    {{ $listings->total() }} Pending

                </span>

            </div>


            {{-- Listing Table --}}
            <div class="table-responsive">

                <table class="table admin-table mb-0">

                    <thead>

                        <tr>
                            <th>Product</th>
                            <th>Seller</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($listings as $listing)

                            <tr>

                                {{-- Product Information --}}
                                <td>

                                    <div class="admin-product">

                                        @if ($listing->image)

                                        <img src="{{ asset('storage/' . $listing->image) }}"
                                            alt="{{ $listing->name }}"
                                            class="admin-product-image"
                                            width="64"
                                            height="80"
                                            loading="lazy">

                                        @else

                                            <div class="admin-product-image
                                                admin-product-placeholder">

                                                No Photo

                                            </div>

                                        @endif

                                        <div>

                                            <h3 class="admin-product-name">

                                                {{ $listing->name }}

                                            </h3>

                                            <p class="product-meta mb-0">

                                                {{ $listing->brand ?? '-' }}

                                            </p>

                                        </div>

                                    </div>

                                </td>


                                {{-- Seller --}}
                                <td>

                                    {{ $listing->seller->username }}

                                </td>


                                {{-- Category --}}
                                <td>

                                    {{ $listing->category->name }}

                                </td>


                                {{-- Price --}}
                                <td class="text-nowrap fw-semibold">

                                    Rp {{ number_format($listing->price, 0, ',', '.') }}

                                </td>


                                {{-- Status --}}
                                <td>

                                    <span class="status-badge status-{{ $listing->status }}">

                                        {{ ucfirst($listing->status) }}

                                    </span>

                                </td>


                                {{-- Action --}}
                                <td class="text-end">

                                    <a href="{{ route('admin.verifications.show', $listing) }}"
                                        class="btn btn-law-outline btn-sm text-nowrap">

                                        Review Listing

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="admin-empty-state">

                                        <div class="admin-empty-icon">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                width="36" height="36"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                viewBox="0 0 24 24">

                                                <circle cx="12" cy="12" r="9"/>

                                                <path d="m8 12 3 3 5-6"/>

                                            </svg>

                                        </div>

                                        <h2>You're all caught up.</h2>

                                        <p class="text-law-muted">

                                            There are no pending listings
                                            to review at the moment.

                                        </p>

                                        <a href="{{ route('admin.dashboard') }}"
                                            class="btn btn-law-outline">

                                            Back to Dashboard

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Pagination --}}
        <div class="catalog-pagination mt-4">

            {{ $listings->links('pagination::bootstrap-5') }}

        </div>

    </div>

</section>

@endsection