@extends('layouts.app')

@section('title', 'Shopping Cart - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        {{-- Page Heading --}}
        <div class="mb-5">

            <h1 class="catalog-title">
                Shopping Cart
            </h1>

            <p class="text-law-muted">
                Select the items you want to purchase.
            </p>

        </div>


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

            {{-- Left Column: Cart Items --}}
            <div class="col-lg-8">

                <div class="cart-items-panel">

                    <div class="d-flex justify-content-between
                        align-items-center mb-4">

                        <h2 class="mb-0">
                            Your Items
                        </h2>

                        <span class="text-law-muted small">
                            {{ $cartItems->count() }} items
                        </span>

                    </div>


                    @forelse ($cartItems as $cartItem)

                        <div class="cart-item">

                            {{-- Product Selection --}}
                            <div class="cart-selection">

                                <input type="checkbox"
                                    class="form-check-input cart-checkbox"
                                    name="cart_item_ids[]"
                                    value="{{ $cartItem->id }}"
                                    data-price="{{ $cartItem->listing->price }}"
                                    data-seller="{{ $cartItem->listing->seller_id }}"
                                    form="checkout-form"
                                    aria-label="Select {{ $cartItem->listing->name }}"
                                    @disabled($cartItem->listing->status !== 'active')>

                            </div>


                            {{-- Product Photo --}}
                            <div class="cart-image-wrapper">

                                @if ($cartItem->listing->image)

                                    <img src="{{ asset('storage/' . $cartItem->listing->image) }}"
                                        alt="{{ $cartItem->listing->name }}"
                                        class="cart-product-image"
                                        loading="lazy">

                                @else

                                    <div class="cart-product-image product-placeholder">
                                        No Photo
                                    </div>

                                @endif

                            </div>


                            {{-- Product Information --}}
                            <div class="cart-product-info">

                                <h3 class="cart-product-name">
                                    {{ $cartItem->listing->name }}
                                </h3>

                                <p class="text-law-muted small mb-2">

                                    Seller:
                                    {{ $cartItem->listing->seller->username }}

                                </p>

                                {{-- Availability --}}
                                @if ($cartItem->listing->status === 'active')

                                    <span class="status-badge status-active">
                                        Available
                                    </span>

                                @else

                                    <span class="status-badge status-rejected">
                                        Unavailable
                                    </span>

                                @endif


                                {{-- Remove Product --}}
                                <form action="{{ route('cart.destroy', $cartItem) }}"
                                    method="POST"
                                    class="mt-3"
                                    onsubmit="return confirm('Remove this product from cart?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="cart-remove-button">

                                        Remove

                                    </button>

                                </form>

                            </div>


                            {{-- Product Price --}}
                            <div class="cart-product-price">

                                Rp {{ number_format($cartItem->listing->price, 0, ',', '.') }}

                            </div>

                        </div>

                    @empty

                        {{-- Empty Cart --}}
                        <div class="cart-empty text-center">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="56"
                                height="56"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.2"
                                viewBox="0 0 24 24">

                                <path d="M6 7h12l2 14H4L6 7Z"/>
                                <path d="M9 9V6a3 3 0 0 1 6 0v3"/>

                            </svg>

                            <h2 class="mt-4">
                                Your cart is empty.
                            </h2>

                            <p class="text-law-muted">
                                Discover something worth keeping.
                            </p>

                            <a href="{{ route('catalog.index') }}"
                                class="btn btn-law-primary">

                                Explore Collection

                            </a>

                        </div>

                    @endforelse

                </div>


                {{-- Continue Shopping --}}
                <div class="mt-4">

                    <a href="{{ route('catalog.index') }}"
                        class="text-decoration-underline">

                        &larr; Continue Shopping

                    </a>

                </div>

            </div>


            {{-- Right Column: Order Summary --}}
            <div class="col-lg-4">

                <div class="cart-summary">

                    <h2 class="mb-4">
                        Order Summary
                    </h2>


                    {{-- Selected Items --}}
                    <div class="summary-row">

                        <span class="text-law-muted">
                            Selected Items
                        </span>

                        <span id="selected-count">
                            0
                        </span>

                    </div>

                    <hr class="my-4">


                    {{-- Subtotal --}}
                    <div class="summary-row align-items-center">

                        <span class="fw-medium">
                            Subtotal
                        </span>

                        <span id="subtotal"
                            class="cart-subtotal">

                            Rp 0

                        </span>

                    </div>

                    <p class="text-law-muted small mt-3">
                        Shipping fee will be added at checkout.
                    </p>


                    {{-- Seller Warning --}}
                    <div id="cart-warning"
                        class="alert alert-warning small d-none"
                        role="alert">
                    </div>


                    {{-- Checkout Form --}}
                    <form id="checkout-form"
                        action="{{ route('checkout.index') }}"
                        method="GET">

                        <input type="hidden"
                            name="source"
                            value="cart">

                        <button type="submit"
                            id="checkout-button"
                            class="btn btn-law-primary w-100 mt-3"
                            disabled>

                            Proceed to Checkout

                        </button>

                    </form>


                    {{-- Checkout Information --}}
                    <p class="text-law-muted small text-center mt-3 mb-0">

                        You can only checkout items from the same seller.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection


@push('scripts')

<script>
    const checkboxes = document.querySelectorAll('.cart-checkbox');
    const subtotalElement = document.getElementById('subtotal');
    const selectedCount = document.getElementById('selected-count');
    const warning = document.getElementById('cart-warning');
    const checkoutButton = document.getElementById('checkout-button');

    // Menghitung jumlah barang dan subtotal
    function updateSubtotal() {

        let subtotal = 0;
        let count = 0;

        const sellers = new Set();

        checkboxes.forEach(checkbox => {

            if (checkbox.checked && !checkbox.disabled) {

                subtotal += Number(checkbox.dataset.price);
                count++;

                sellers.add(checkbox.dataset.seller);

            }

        });

        selectedCount.textContent = count;

        subtotalElement.textContent =
            'Rp ' + subtotal.toLocaleString('id-ID');

        // Checkout hanya aktif jika barang dipilih
        // dan seluruh barang berasal dari seller yang sama
        checkoutButton.disabled = count === 0 || sellers.size > 1;

    }


    // Memastikan barang berasal dari seller yang sama
    checkboxes.forEach(checkbox => {

        checkbox.addEventListener('change', function () {

            const selected = document.querySelectorAll(
                '.cart-checkbox:checked:not(:disabled)'
            );

            const sellers = new Set(
                Array.from(selected).map(item => item.dataset.seller)
            );

            if (sellers.size > 1) {

                this.checked = false;

                warning.textContent =
                    'You can only checkout products from the same seller.';

                warning.classList.remove('d-none');

            } else {

                warning.textContent = '';

                warning.classList.add('d-none');

            }

            updateSubtotal();

        });

    });

    updateSubtotal();

</script>

@endpush