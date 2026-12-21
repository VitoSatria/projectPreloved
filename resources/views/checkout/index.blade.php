@extends('layouts.app')

@section('title', 'Checkout - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        {{-- Page Heading --}}
        <div class="mb-5">

            @if ($checkout['source'] === 'cart')

                <a href="{{ route('cart.index') }}"
                    class="text-law-muted">

                    &larr; Back to Cart

                </a>

            @else

                <a href="{{ route('catalog.show', $checkout['listing_id']) }}"
                    class="text-law-muted">

                    &larr; Back to Product

                </a>

            @endif

            <h1 class="catalog-title mt-3">
                Checkout
            </h1>

            <p class="text-law-muted">
                Complete your shipping and payment information.
            </p>

        </div>


        {{-- Checkout Progress --}}
        <div class="checkout-progress mb-5">

            <span>Shopping</span>

            <span>&rarr;</span>

            <span class="checkout-step-active">
                Checkout
            </span>

            <span>&rarr;</span>

            <span>Complete</span>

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


        <form action="{{ route('checkout.store') }}"
            method="POST"
            onsubmit="return confirm('Confirm this simulated payment?')">

            @csrf

            {{-- Checkout Source --}}
            <input type="hidden"
                name="source"
                value="{{ $checkout['source'] }}">


            {{-- Selected Cart Items --}}
            @if ($checkout['source'] === 'cart')

                @foreach ($checkout['cart_item_ids'] as $cartItemId)

                    <input type="hidden"
                        name="cart_item_ids[]"
                        value="{{ $cartItemId }}">

                @endforeach

            @else

                {{-- Buy Now Product --}}
                <input type="hidden"
                    name="listing_id"
                    value="{{ $checkout['listing_id'] }}">

            @endif


            <div class="row g-4 g-lg-5">

                {{-- Left Column --}}
                <div class="col-lg-7">

                    {{-- Shipping Information --}}
                    <div class="listing-form-panel mb-4">

                        <h2 class="mb-4">
                            Shipping Information
                        </h2>


                        {{-- Recipient Name --}}
                        <div class="mb-4">

                            <label for="recipient_name"
                                class="form-label">

                                Recipient Name

                            </label>

                            <input type="text"
                                id="recipient_name"
                                name="recipient_name"
                                class="form-control"
                                placeholder="Enter recipient name"
                                value="{{ old('recipient_name', auth()->user()->name) }}"
                                required>

                        </div>


                        {{-- Phone Number --}}
                        <div class="mb-4">

                            <label for="recipient_phone"
                                class="form-label">

                                Phone Number

                            </label>

                            <input type="tel"
                                id="recipient_phone"
                                name="recipient_phone"
                                class="form-control"
                                placeholder="Enter phone number"
                                value="{{ old('recipient_phone', auth()->user()->phone) }}"
                                required>

                        </div>


                        {{-- Shipping Address --}}
                        <div class="mb-0">

                            <label for="shipping_address"
                                class="form-label">

                                Shipping Address

                            </label>

                            <textarea id="shipping_address"
                                name="shipping_address"
                                class="form-control"
                                rows="5"
                                placeholder="Enter your complete shipping address"
                                required>{{ old('shipping_address', auth()->user()->address) }}</textarea>

                        </div>

                    </div>


                    {{-- Payment Method --}}
                    <div class="listing-form-panel">

                        <h2 class="mb-4">
                            Payment Method
                        </h2>

                        <div class="checkout-payment-method">

                            <div class="d-flex align-items-center gap-3">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    width="36"
                                    height="36"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.4">

                                    <rect x="2" y="5"
                                        width="20" height="14" rx="2"/>

                                    <path d="M2 10h20"/>
                                    <path d="M6 15h4"/>

                                </svg>

                                <div>

                                    <h5 class="mb-1">
                                        Simulated Payment
                                    </h5>

                                    <p class="text-law-muted small mb-0">
                                        No real money will be charged.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- Right Column: Order Summary --}}
                <div class="col-lg-5">

                    <div class="cart-summary">

                        <h2 class="mb-3">
                            Order Summary
                        </h2>

                        <p class="text-law-muted small mb-4">

                            Seller: {{ $checkout['seller']->username }}

                        </p>


                        {{-- Order Items --}}
                        @foreach ($checkout['listings'] as $listing)

                            <div class="checkout-item">

                                @if ($listing->image)

                                    <img src="{{ asset('storage/' . $listing->image) }}"
                                        alt="{{ $listing->name }}"
                                        class="checkout-item-image">

                                @else

                                    <div class="checkout-item-image product-placeholder">
                                        No Photo
                                    </div>

                                @endif

                                <div class="checkout-item-info">

                                    <h5 class="mb-2">
                                        {{ $listing->name }}
                                    </h5>

                                    <p class="text-law-primary fw-semibold mb-0">

                                        Rp {{ number_format($listing->price, 0, ',', '.') }}

                                    </p>

                                </div>

                            </div>

                        @endforeach


                        {{-- Payment Details --}}
                        <div class="mt-4">

                            {{-- Subtotal --}}
                            <div class="summary-row mb-3">

                                <span class="text-law-muted">
                                    Subtotal
                                </span>

                                <span>
                                    Rp {{ number_format($checkout['subtotal'], 0, ',', '.') }}
                                </span>

                            </div>


                            {{-- Shipping Fee --}}
                            <div class="summary-row mb-3">

                                <span class="text-law-muted">
                                    Shipping Fee
                                </span>

                                <span>
                                    Rp {{ number_format($checkout['shipping_fee'], 0, ',', '.') }}
                                </span>

                            </div>

                            <hr class="my-4">


                            {{-- Total Payment --}}
                            <p class="fw-medium mb-2">
                                Total Payment
                            </p>

                            <h3 class="checkout-total">

                                Rp {{ number_format($checkout['total'], 0, ',', '.') }}

                            </h3>

                        </div>


                        {{-- Payment Button --}}
                        <button type="submit"
                            class="btn btn-law-primary w-100 mt-4">

                            Pay Now

                        </button>

                        <p class="text-law-muted small text-center mt-3 mb-0">
                            This transaction uses simulated payment.
                        </p>

                    </div>

                </div>

            </div>

        </form>

    </div>

</section>

@endsection