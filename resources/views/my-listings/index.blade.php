@extends('layouts.app')

@section('title', 'My Listings - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        {{-- Page Heading --}}
        <div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

            <div>

                <h1 class="catalog-title">
                    My Listings
                </h1>

                <p class="text-law-muted mb-0">
                    Manage your preloved listings.
                </p>

            </div>

            <a href="{{ route('my-listings.create') }}"
                class="btn btn-law-primary">

                + Sell an Item

            </a>

        </div>


        {{-- Notification --}}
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


        {{-- Listing Count --}}
        <div class="mb-3">

            <p class="text-law-muted mb-0">
                {{ $listings->total() }} listings
            </p>

        </div>


        {{-- Listing Table --}}
        <div class="listing-table-wrapper">

            <div class="table-responsive">

                <table class="table listing-table mb-0">

                    <thead>

                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Condition</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($listings as $listing)

                            <tr>

                                {{-- Product Information --}}
                                <td>

                                    <div class="listing-product">

                                        @if ($listing->image)

                                            <img src="{{ asset('storage/' . $listing->image) }}"
                                                alt="{{ $listing->name }}"
                                                class="listing-thumbnail"
                                                loading="lazy">

                                        @else

                                            <div class="listing-thumbnail
                                                product-placeholder">

                                                No Photo

                                            </div>

                                        @endif

                                        <div>

                                            <h5 class="listing-product-name">
                                                {{ $listing->name }}
                                            </h5>

                                            <p class="product-meta mb-0">
                                                {{ $listing->category->name }}
                                            </p>

                                        </div>

                                    </div>

                                </td>


                                {{-- Price --}}
                                <td class="text-nowrap">

                                    <span class="fw-semibold text-law-primary">

                                        Rp {{ number_format($listing->price, 0, ',', '.') }}

                                    </span>

                                </td>


                                {{-- Condition --}}
                                <td class="text-nowrap">

                                    {{ ucfirst(str_replace('_', ' ', $listing->condition)) }}

                                </td>


                                {{-- Status --}}
                                <td>

                                    <span class="status-badge status-{{ $listing->status }}">

                                        {{ ucfirst($listing->status) }}

                                    </span>

                                    @if ($listing->status === 'rejected' && $listing->rejection_reason)

                                        <p class="rejection-reason mb-0">
                                            Reason: {{ $listing->rejection_reason }}
                                        </p>

                                    @endif

                                </td>


                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex flex-wrap gap-2">

                                        {{-- Edit --}}
                                        @if (in_array($listing->status, ['draft', 'active', 'rejected']))

                                            <a href="{{ route('my-listings.edit', $listing) }}"
                                                class="btn btn-law-outline btn-sm listing-action">

                                                Edit

                                            </a>

                                        @endif


                                        {{-- Submit for Verification --}}
                                        @if (in_array($listing->status, ['draft', 'rejected']))

                                            <form action="{{ route('my-listings.submit', $listing) }}"
                                                method="POST">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="btn btn-law-primary btn-sm listing-action">

                                                    Submit

                                                </button>

                                            </form>

                                        @endif


                                        {{-- Archive --}}
                                        @if (in_array($listing->status, ['draft', 'active', 'rejected']))

                                            <form action="{{ route('my-listings.archive', $listing) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to archive this listing?')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="btn btn-outline-danger btn-sm listing-action">

                                                    Archive

                                                </button>

                                            </form>

                                        @endif


                                        {{-- Status Information --}}
                                        @if ($listing->status === 'pending')

                                            <span class="text-law-muted small">
                                                Under Review
                                            </span>

                                        @elseif ($listing->status === 'sold')

                                            <span class="text-law-muted small">
                                                Sold
                                            </span>

                                        @elseif ($listing->status === 'archived')

                                            <span class="text-law-muted small">
                                                Archived
                                            </span>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5">

                                    <div class="text-center py-5">

                                        <h2>No listings yet.</h2>

                                        <p class="text-law-muted">
                                            Start selling your preloved items.
                                        </p>

                                        <a href="{{ route('my-listings.create') }}"
                                            class="btn btn-law-primary">

                                            Sell Your First Item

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