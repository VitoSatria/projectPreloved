@extends('layouts.app')

@section('title', 'Review Listing - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        {{-- Back Navigation --}}
        <div class="mb-4">

            <a href="{{ route('admin.verifications.index') }}">

                &larr; Back to Verifications

            </a>

        </div>


        {{-- Page Heading --}}
        <div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-5">

            <div>

                <h1 class="catalog-title">
                    Review Listing
                </h1>

                <p class="text-law-muted mb-0">

                    Inspect product information before
                    approving the listing.

                </p>

            </div>

            <span class="status-badge status-{{ $listing->status }}">

                {{ ucfirst($listing->status) }}

            </span>

        </div>


        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Product Review --}}
        <div class="row g-4 g-lg-5">

            {{-- LEFT COLUMN: Product Photo --}}
            <div class="col-lg-5">

                @if ($listing->image)

                <img src="{{ asset('storage/' . $listing->image) }}"
                    alt="{{ $listing->name }}"
                    class="admin-review-image img-fluid w-100">

                @else

                    <div class="admin-review-image product-placeholder">

                        No Photo Available

                    </div>

                @endif

            </div>


            {{-- RIGHT COLUMN: Product Information --}}
            <div class="col-lg-7">

                <p class="admin-eyebrow">

                    {{ $listing->category->name }}

                </p>

                <h2 class="admin-review-title">

                    {{ $listing->name }}

                </h2>

                <p class="admin-review-price">

                    Rp {{ number_format($listing->price, 0, ',', '.') }}

                </p>


                {{-- Product Details --}}
                <div class="admin-review-information">

                    <div class="admin-review-row">

                        <span>Seller</span>

                        <strong>

                            {{ $listing->seller->username }}

                        </strong>

                    </div>

                    <div class="admin-review-row">

                        <span>Category</span>

                        <strong>

                            {{ $listing->category->name }}

                        </strong>

                    </div>

                    <div class="admin-review-row">

                        <span>Brand</span>

                        <strong>

                            {{ $listing->brand ?? '-' }}

                        </strong>

                    </div>

                    <div class="admin-review-row">

                        <span>Condition</span>

                        <strong>

                            {{ ucwords(str_replace('_', ' ', $listing->condition)) }}

                        </strong>

                    </div>

                    <div class="admin-review-row">

                        <span>Status</span>

                        <span class="status-badge status-{{ $listing->status }}">

                            {{ ucfirst($listing->status) }}

                        </span>

                    </div>

                </div>


                {{-- Product Description --}}
                <div class="mt-4">

                    <h3 class="mb-3">
                        Description
                    </h3>

                    <p class="admin-review-description">

                        {{ $listing->description }}

                    </p>

                </div>


                {{-- Verification Actions --}}
                @if ($listing->status === 'pending')

                    <div class="admin-action-panel mt-4">

                        <h2 class="mb-3">

                            Verification Decision

                        </h2>

                        {{-- Approve Listing --}}
                        <div class="admin-approve-box">

                            <h3>Approve Listing</h3>

                            <p class="text-law-muted">

                                Approving this listing will make
                                the product available in the public catalog.

                            </p>

                            <form action="{{ route('admin.verifications.approve', $listing) }}"
                                method="POST"
                                onsubmit="return confirm('Approve this listing?')">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="btn btn-success w-100">

                                    Approve Listing

                                </button>

                            </form>

                        </div>


                        <hr class="my-4">


                        {{-- Reject Listing --}}
                        <div class="admin-reject-box">

                            <h3>Reject Listing</h3>

                            <p class="text-law-muted">

                                Provide a reason so the seller can
                                correct the submitted listing.

                            </p>

                            <form action="{{ route('admin.verifications.reject', $listing) }}"
                                method="POST"
                                onsubmit="return confirm('Reject this listing?')">

                                @csrf
                                @method('PATCH')

                                <div class="mb-3">

                                    <label for="rejection_reason"
                                        class="form-label">

                                        Rejection Reason

                                    </label>

                                    <textarea id="rejection_reason"
                                        name="rejection_reason"
                                        class="form-control @error('rejection_reason') is-invalid @enderror"
                                        rows="4"
                                        placeholder="Explain why this listing is rejected..."
                                        required
                                        maxlength="1000">{{ old('rejection_reason') }}</textarea>

                                    @error('rejection_reason')

                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>

                                    @enderror

                                </div>

                                <button type="submit"
                                    class="btn btn-admin-reject w-100">

                                    Reject Listing

                                </button>

                            </form>

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>

@endsection