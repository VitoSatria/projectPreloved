@extends('layouts.app')

@section('title', 'My Sales - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        <div class="order-history-wrapper">

            {{-- Page Heading --}}
            <div class="mb-5">

                <h1 class="catalog-title">
                    My Sales
                </h1>

                <p class="text-law-muted">
                    Manage your sales and monitor order shipments.
                </p>

            </div>


            {{-- Transaction Navigation --}}
            <div class="order-navigation mb-4">

                <a href="{{ route('orders.purchases') }}"
                    class="order-nav-link">

                    My Purchases

                </a>

                <a href="{{ route('orders.sales') }}"
                    class="order-nav-link active">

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
                {{ $orders->total() }} sales
            </p>


            {{-- Sales History --}}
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

                                    Buyer: {{ $order->buyer->username }}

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
                                        Order Total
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

                                Payment received. Please prepare the shipment.

                            @elseif ($order->status === 'shipped')

                                Waiting for buyer to confirm receipt.

                            @elseif ($order->status === 'completed')

                                This transaction has been completed.

                            @endif

                        </div>


                        {{-- View Details --}}
                        <a href="{{ route('orders.show', $order) }}"
                            class="btn {{ $order->status === 'paid' ? 'btn-law-primary' : 'btn-law-outline' }}">

                            @if ($order->status === 'paid')

                                Manage Order &rarr;

                            @else

                                View Order Details &rarr;

                            @endif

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

                        <rect x="3" y="7"
                            width="18" height="14" rx="2"/>

                        <path d="M8 7V5a4 4 0 0 1 8 0v2"/>

                    </svg>

                    <h2 class="mt-4">
                        No sales yet.
                    </h2>

                    <p class="text-law-muted">
                        Your sales history will appear here
                        once someone purchases your item.
                    </p>

                    <a href="{{ route('my-listings.index') }}"
                        class="btn btn-law-primary">

                        Manage My Listings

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