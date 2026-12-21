@extends('layouts.app')

@section('title', 'My Purchases - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        <div class="order-history-wrapper">

            {{-- Page Heading --}}
            <div class="mb-5">

                <h1 class="catalog-title">
                    My Purchases
                </h1>

                <p class="text-law-muted">
                    View your purchases and track your order status.
                </p>

            </div>


            {{-- Transaction Navigation --}}
            <div class="order-navigation mb-4">

                <a href="{{ route('orders.purchases') }}"
                    class="order-nav-link active">

                    My Purchases

                </a>

                <a href="{{ route('orders.sales') }}"
                    class="order-nav-link">

                    My Sales

                </a>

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


            {{-- Order Count --}}
            <p class="text-law-muted mb-3">
                {{ $orders->total() }} purchases
            </p>


            {{-- Purchase History --}}
            @forelse ($orders as $order)

                <div class="order-card mb-4">

                    {{-- Order Header --}}
                    <div class="order-card-header">

                        <div>

                            <p class="text-law-muted small mb-1">
                                Order Number
                            </p>

                            <h5 class="order-card-number mb-1">

                                {{ $order->order_number }}

                            </h5>

                            <p class="text-law-muted small mb-0">

                                {{ $order->paid_at?->format('d M Y, H:i') ?? '-' }}

                            </p>

                        </div>

                        <span class="status-badge status-{{ $order->status }}">

                            {{ ucfirst($order->status) }}

                        </span>

                    </div>


                    {{-- Order Content --}}
                    <div class="order-card-body">

                        <div class="row g-4 align-items-center">

                            {{-- Product Information --}}
                            <div class="col-md-8">

                                <p class="text-law-muted small mb-3">

                                    Seller: {{ $order->seller->username }}

                                </p>

                                @foreach ($order->orderItems as $item)

                                    <div class="order-product">

                                        <div class="order-product-icon">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                width="26"
                                                height="26"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.4">

                                                <path d="M6 7h12l2 14H4L6 7Z"/>
                                                <path d="M9 9V6a3 3 0 0 1 6 0v3"/>

                                            </svg>

                                        </div>

                                        <div>

                                            <h5 class="order-product-name mb-1">

                                                {{ $item->product_name }}

                                            </h5>

                                            <p class="text-law-muted small mb-0">

                                                Rp {{ number_format($item->price, 0, ',', '.') }}

                                            </p>

                                        </div>

                                    </div>

                                @endforeach

                            </div>


                            {{-- Total Payment --}}
                            <div class="col-md-4">

                                <div class="order-card-total">

                                    <p class="text-law-muted small mb-1">
                                        Total Payment
                                    </p>

                                    <h4 class="mb-0">

                                        Rp {{ number_format($order->total, 0, ',', '.') }}

                                    </h4>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Order Footer --}}
                    <div class="order-card-footer">

                        {{-- Status Information --}}
                        <div class="text-law-muted small">

                            @if ($order->status === 'paid')

                                Waiting for seller to ship your order.

                            @elseif ($order->status === 'shipped')

                                Your order has been shipped.

                            @elseif ($order->status === 'completed')

                                This transaction has been completed.

                            @endif

                        </div>


                        {{-- View Detail --}}
                        <a href="{{ route('orders.show', $order) }}"
                            class="btn btn-law-outline">

                            View Order Details &rarr;

                        </a>

                    </div>

                </div>

            @empty

                {{-- Empty State --}}
                <div class="order-empty text-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="56"
                        height="56"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.2">

                        <path d="M6 7h12l2 14H4L6 7Z"/>
                        <path d="M9 9V6a3 3 0 0 1 6 0v3"/>

                    </svg>

                    <h2 class="mt-4">
                        No purchases yet.
                    </h2>

                    <p class="text-law-muted">
                        Your purchase history will appear here.
                    </p>

                    <a href="{{ route('catalog.index') }}"
                        class="btn btn-law-primary">

                        Explore Collection

                    </a>

                </div>

            @endforelse


            {{-- Pagination --}}
            <div class="catalog-pagination mt-4">

                {{ $orders->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</section>

@endsection