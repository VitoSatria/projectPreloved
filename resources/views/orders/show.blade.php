@extends('layouts.app')

@section('title', 'Order Detail - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        {{-- Back Navigation --}}
        <div class="mb-4">

            @if (auth()->id() == $order->buyer_id)

                <a href="{{ route('orders.purchases') }}">
                    &larr; Back to My Purchases
                </a>

            @else

                <a href="{{ route('orders.sales') }}">
                    &larr; Back to My Sales
                </a>

            @endif

        </div>


        {{-- Page Heading --}}
        <div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-5">

            <div>

                <h1 class="catalog-title mb-2">
                    Order Detail
                </h1>

                <p class="text-law-muted mb-0">
                    {{ $order->order_number }}
                </p>

            </div>

            <span class="status-badge status-{{ $order->status }}">
                {{ ucfirst($order->status) }}
            </span>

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


        <div class="row g-4">

            {{-- LEFT COLUMN --}}
            <div class="col-lg-8">

                {{-- Transaction Timeline --}}
                <div class="order-detail-panel mb-4">

                    <h2>Transaction Timeline</h2>

                    @php
                        $steps = [
                            [
                                'label' => 'Payment Received',
                                'date' => $order->paid_at,
                            ],
                            [
                                'label' => 'Order Shipped',
                                'date' => $order->shipped_at,
                            ],
                            [
                                'label' => 'Order Completed',
                                'date' => $order->completed_at,
                            ],
                        ];
                    @endphp

                    <div class="transaction-timeline">

                        @foreach ($steps as $step)

                            <div class="timeline-step {{ $step['date'] ? 'is-done' : '' }}">

                                <div class="timeline-indicator">

                                    @if ($step['date'])
                                        &#10003;
                                    @else
                                        {{ $loop->iteration }}
                                    @endif

                                </div>

                                <div class="timeline-content">

                                    <h3>{{ $step['label'] }}</h3>

                                    <p class="mb-0">

                                        {{ $step['date']?->format('d M Y, H:i') ?? 'Waiting' }}

                                    </p>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>


                {{-- Order Information --}}
                <div class="order-detail-panel mb-4">

                    <h2>Order Information</h2>

                    <div class="receipt-row">

                        <span>Order Number</span>

                        <span class="fw-semibold">
                            {{ $order->order_number }}
                        </span>

                    </div>

                    <div class="receipt-row">

                        <span>Buyer</span>

                        <span>{{ $order->buyer->username }}</span>

                    </div>

                    <div class="receipt-row">

                        <span>Seller</span>

                        <span>{{ $order->seller->username }}</span>

                    </div>

                    <div class="receipt-row">

                        <span>Payment Date</span>

                        <span>
                            {{ $order->paid_at?->format('d M Y, H:i') ?? '-' }}
                        </span>

                    </div>

                </div>


                {{-- Shipping Information --}}
                <div class="order-detail-panel mb-4">

                    <h2>Shipping Information</h2>

                    <div class="receipt-row">

                        <span>Recipient</span>

                        <span class="fw-semibold">
                            {{ $order->recipient_name }}
                        </span>

                    </div>

                    <div class="receipt-row">

                        <span>Phone Number</span>

                        <span>{{ $order->recipient_phone }}</span>

                    </div>

                    <p class="mt-3 mb-2 text-law-muted">
                        Shipping Address
                    </p>

                    <div class="receipt-address">

                        {{ $order->shipping_address }}

                    </div>

                </div>


                {{-- Order Items --}}
                <div class="order-detail-panel">

                    <h2>Order Items</h2>

                    <div class="table-responsive">

                        <table class="table mb-0">

                            <thead>

                                <tr>
                                    <th>Product Name</th>
                                    <th class="text-end">Price</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach ($order->orderItems as $item)

                                    <tr>

                                        <td class="py-3">

                                            {{ $item->product_name }}

                                        </td>

                                        <td class="text-end py-3 text-nowrap">

                                            Rp {{ number_format($item->price, 0, ',', '.') }}

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            {{-- RIGHT COLUMN --}}
            <div class="col-lg-4">

                <div class="cart-summary">

                    <h2 class="mb-4">
                        Payment Summary
                    </h2>

                    <div class="summary-row">

                        <span>Subtotal</span>

                        <span>

                            Rp {{ number_format($order->subtotal, 0, ',', '.') }}

                        </span>

                    </div>

                    <div class="summary-row">

                        <span>Shipping Fee</span>

                        <span>

                            Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}

                        </span>

                    </div>

                    <hr>

                    <p class="text-law-muted mb-1">
                        Total Payment
                    </p>

                    <h3 class="checkout-total mb-4">

                        Rp {{ number_format($order->total, 0, ',', '.') }}

                    </h3>

                    <hr>


                    {{-- Seller: Paid --}}
                    @if (auth()->id() == $order->seller_id && $order->status === 'paid')

                        <p class="text-law-muted">

                            Payment has been received.
                            Please prepare and ship the order.

                        </p>

                        <form action="{{ route('orders.ship', $order) }}"
                            method="POST"
                            onsubmit="return confirm('Confirm order shipment?')">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="btn btn-law-primary w-100">

                                Mark as Shipped

                            </button>

                        </form>


                    {{-- Buyer: Paid --}}
                    @elseif (auth()->id() == $order->buyer_id && $order->status === 'paid')

                        <div class="order-status-message">

                            <h4>Awaiting Shipment</h4>

                            <p class="mb-0">

                                The seller is preparing your order.

                            </p>

                        </div>


                    {{-- Buyer: Shipped --}}
                    @elseif (auth()->id() == $order->buyer_id && $order->status === 'shipped')

                        <p class="text-law-muted">

                            Confirm receipt once your order
                            has arrived.

                        </p>

                        <form action="{{ route('orders.complete', $order) }}"
                            method="POST"
                            onsubmit="return confirm('Confirm that you have received the order?')">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="btn btn-law-primary w-100">

                                Confirm Received

                            </button>

                        </form>


                    {{-- Seller: Shipped --}}
                    @elseif (auth()->id() == $order->seller_id && $order->status === 'shipped')

                        <div class="order-status-message">

                            <h4>Order Shipped</h4>

                            <p class="mb-0">

                                Waiting for the buyer to confirm receipt.

                            </p>

                        </div>


                    {{-- Completed --}}
                    @elseif ($order->status === 'completed')

                        <div class="order-status-message order-completed">

                            <h4>&#10003; Order Completed</h4>

                            <p class="mb-0">

                                This transaction has been completed successfully.

                            </p>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

@endsection