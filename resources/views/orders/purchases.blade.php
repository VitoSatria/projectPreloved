<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Purchases - Lawasan</title>
</head>

<body>

    <h1>My Purchases</h1>

    <a href="{{ route('home') }}">Back to Home</a>

    <hr>

    {{-- Notifikasi keberhasilan --}}
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    {{-- Tabel riwayat pembelian --}}
    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>Order Number</th>
                <th>Seller</th>
                <th>Products</th>
                <th>Total</th>
                <th>Status</th>
                <th>Purchase Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($orders as $order)

                <tr>

                    <td>{{ $order->order_number }}</td>

                    <td>{{ $order->seller->username }}</td>

                    <td>
                        @foreach ($order->orderItems as $item)
                            <p>{{ $item->product_name }}</p>
                        @endforeach
                    </td>

                    <td>
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </td>

                    <td>{{ $order->status }}</td>

                    <td>
                        {{ $order->paid_at?->format('d-m-Y H:i') ?? '-' }}
                    </td>

                    <td>
                        <a href="{{ route('orders.show', $order) }}">
                            View Detail
                        </a>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7">You have no purchases yet.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

    {{ $orders->links() }}

</body>

</html>