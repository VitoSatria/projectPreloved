<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Detail - Lawasan</title>
</head>

<body>

    <h1>Order Detail</h1>

    {{-- Navigasi berdasarkan peran pengguna --}}
    @if (auth()->id() == $order->buyer_id)

        <a href="{{ route('orders.purchases') }}">
            Back to My Purchases
        </a>

    @else

        <a href="{{ route('orders.sales') }}">
            Back to My Sales
        </a>

    @endif

    <hr>

    {{-- Notifikasi keberhasilan --}}
    @if (session('success'))

        <p style="color: green;">
            {{ session('success') }}
        </p>

    @endif

    {{-- Informasi transaksi --}}
    <h2>Order Information</h2>

    <p>Order Number: {{ $order->order_number }}</p>
    <p>Buyer: {{ $order->buyer->username }}</p>
    <p>Seller: {{ $order->seller->username }}</p>
    <p>Status: {{ $order->status }}</p>

    <hr>

    {{-- Informasi pengiriman --}}
    <h2>Shipping Information</h2>

    <p>Recipient: {{ $order->recipient_name }}</p>
    <p>Phone: {{ $order->recipient_phone }}</p>
    <p>Address: {{ $order->shipping_address }}</p>

    <hr>

    {{-- Daftar barang dalam transaksi --}}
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
    <h2>Payment Summary</h2>

    <p>
        Subtotal:
        Rp {{ number_format($order->subtotal, 0, ',', '.') }}
    </p>

    <p>
        Shipping Fee:
        Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}
    </p>

    <h3>
        Total:
        Rp {{ number_format($order->total, 0, ',', '.') }}
    </h3>

    <hr>

    {{-- Informasi waktu transaksi --}}
    <h2>Transaction Timeline</h2>

    <p>
        Paid At:
        {{ $order->paid_at?->format('d-m-Y H:i') ?? '-' }}
    </p>

    <p>
        Shipped At:
        {{ $order->shipped_at?->format('d-m-Y H:i') ?? '-' }}
    </p>

    <p>
        Completed At:
        {{ $order->completed_at?->format('d-m-Y H:i') ?? '-' }}
    </p>

    <hr>

    {{-- Konfirmasi pengiriman oleh seller --}}
    @if (auth()->id() == $order->seller_id && $order->status === 'paid')

        <form action="{{ route('orders.ship', $order) }}"
            method="POST"
            onsubmit="return confirm('Confirm order shipment?')">

            @csrf
            @method('PATCH')

            <button type="submit">Mark as Shipped</button>

        </form>

    @endif

    {{-- Konfirmasi penerimaan barang oleh buyer --}}
    @if (auth()->id() == $order->buyer_id && $order->status === 'shipped')

        <form action="{{ route('orders.complete', $order) }}"
            method="POST"
            onsubmit="return confirm('Confirm that you have received the order?')">

            @csrf
            @method('PATCH')

            <button type="submit">Confirm Received</button>

        </form>

    @endif

    {{-- Informasi transaksi selesai --}}
    @if ($order->status === 'completed')

        <p style="color: green;">
            This transaction has been completed.
        </p>

    @endif

</body>

</html>

