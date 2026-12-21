<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payment Success - Lawasan</title>
</head>

<body>

    <h1 style="color: green;">Payment Successful!</h1>

    <p>Thank you for shopping at Lawasan.</p>

    <hr>

    {{-- Informasi transaksi --}}
    <h2>Order Information</h2>

    <p>Order Number: {{ $order->order_number }}</p>
    <p>Status: {{ $order->status }}</p>
    <p>Seller: {{ $order->seller->username }}</p>
    <p>Payment Date: {{ $order->paid_at->format('d-m-Y H:i') }}</p>

    <hr>

    {{-- Informasi pengiriman --}}
    <h2>Shipping Information</h2>

    <p>Recipient: {{ $order->recipient_name }}</p>
    <p>Phone: {{ $order->recipient_phone }}</p>
    <p>Address: {{ $order->shipping_address }}</p>

    <hr>

    {{-- Detail barang yang dibeli --}}
    <h2>Order Items</h2>

    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>Product Name</th>
                <th>Price</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($order->orderItems as $item)
            <tr>
                <td>{{ $item->product_name }}</td>

                <td>
                    Rp {{ number_format($item->price, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

    <hr>

    {{-- Ringkasan pembayaran --}}
    <p>Subtotal: Rp {{ number_format($order->subtotal, 0, ',', '.') }}</p>

    <p>Shipping Fee: Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</p>

    <h3>Total Paid: Rp {{ number_format($order->total, 0, ',', '.') }}</h3>

    <hr>

    <a href="{{ route('orders.purchases') }}">My Purchases</a>

    <a href="{{ route('catalog.index') }}">Continue Shopping</a>

    <a href="{{ route('home') }}">Back to Home</a>

</body>

</html>