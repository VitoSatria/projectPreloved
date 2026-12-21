@extends('layouts.app')

@section('title', 'Payment Success - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        <div class="payment-success-wrapper">

            {{-- Success Heading --}}
            <div class="text-center mb-5">

                <div class="payment-success-icon">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="42"
                        height="42"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <path d="m5 12 4 4L19 6"/>

                    </svg>

                </div>

                <h1 class="payment-success-title">
                    Payment Successful!
                </h1>

                <p class="text-law-muted">
                    Thank you for shopping at Lawasan.
                    Your order has been placed successfully.
                </p>

            </div>


            {{-- Transaction Information --}}
            <div class="payment-receipt">

                {{-- Receipt Heading --}}
                <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-3 mb-4">

                    <h2 class="mb-0">
                        Order Information
                    </h2>

                    <span class="status-badge status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>

                </div>


                {{-- Order Number --}}
                <div class="receipt-order-number mb-4">

                    <p class="text-law-muted small mb-1">
                        Order Number
                    </p>

                    <h4 class="mb-0">
                        {{ $order->order_number }}
                    </h4>

                </div>


                {{-- Transaction Details --}}
                <div class="receipt-row">

                    <span class="text-law-muted">
                        Seller
                    </span>

                    <span>
                        {{ $order->seller->username }}
                    </span>

                </div>

                <div class="receipt-row">

                    <span class="text-law-muted">
                        Payment Date
                    </span>

                    <span>
                        {{ $order->paid_at->format('d-m-Y H:i') }}
                    </span>

                </div>

                <div class="receipt-row">

                    <span class="text-law-muted">
                        Payment Method
                    </span>

                    <span>
                        Simulated Payment
                    </span>

                </div>

                <hr class="my-4">


                {{-- Shipping Information --}}
                <h2 class="mb-3">
                    Shipping Information
                </h2>

                <div class="receipt-row">

                    <span class="text-law-muted">
                        Recipient
                    </span>

                    <span>
                        {{ $order->recipient_name }}
                    </span>

                </div>

                <div class="receipt-row">

                    <span class="text-law-muted">
                        Phone Number
                    </span>

                    <span>
                        {{ $order->recipient_phone }}
                    </span>

                </div>

                <div class="mt-3">

                    <p class="text-law-muted small mb-2">
                        Shipping Address
                    </p>

                    <div class="receipt-address">

                        {{ $order->shipping_address }}

                    </div>

                </div>

                <hr class="my-4">


                {{-- Order Items --}}
                <h2 class="mb-4">
                    Order Items
                </h2>

                <div class="table-responsive">

                    <table class="table mb-0">

                        <thead>

                            <tr>

                                <th>Product Name</th>

                                <th class="text-end">
                                    Price
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($order->orderItems as $item)

                                <tr>

                                    <td>
                                        {{ $item->product_name }}
                                    </td>

                                    <td class="text-end text-nowrap">

                                        Rp {{ number_format($item->price, 0, ',', '.') }}

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- Payment Summary --}}
                <div class="receipt-payment-summary mt-4">

                    <div class="summary-row mb-3">

                        <span class="text-law-muted">
                            Subtotal
                        </span>

                        <span>

                            Rp {{ number_format($order->subtotal, 0, ',', '.') }}

                        </span>

                    </div>

                    <div class="summary-row mb-3">

                        <span class="text-law-muted">
                            Shipping Fee
                        </span>

                        <span>

                            Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}

                        </span>

                    </div>

                    <hr class="my-4">

                    <div class="summary-row">

                        <span class="fw-semibold">
                            Total Paid
                        </span>

                        <h3 class="checkout-total mb-0">

                            Rp {{ number_format($order->total, 0, ',', '.') }}

                        </h3>

                    </div>

                </div>

            </div>


            {{-- Next Step Information --}}
            <div class="payment-next-step mt-4">

                <h5>What's next?</h5>

                <p class="text-law-muted small mb-0">
                    You can track your order status
                    through the My Purchases page.
                </p>

            </div>


            {{-- Navigation Buttons --}}
            <div class="d-flex flex-column flex-sm-row gap-3 mt-4">

                <a href="{{ route('orders.purchases') }}"
                    class="btn btn-law-primary flex-fill">

                    View My Purchases

                </a>

                <a href="{{ route('catalog.index') }}"
                    class="btn btn-law-outline flex-fill">

                    Continue Shopping

                </a>

            </div>

            <div class="text-center mt-4">

                <a href="{{ route('home') }}"
                    class="text-law-muted text-decoration-underline">

                    Back to Home

                </a>

            </div>

        </div>

    </div>

</section>

@endsection