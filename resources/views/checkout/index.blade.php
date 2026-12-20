<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Checkout - Lawasan</title>
</head>

<body>

    <h1>Checkout</h1>

    @if ($checkout['source'] === 'cart')
    <a href="{{ route('cart.index') }}">Back to Cart</a>
    @else
    <a href="{{ route('catalog.show', $checkout['listing_id']) }}">
        Back to Product
    </a>
    @endif

    <hr>

    {{-- Menampilkan pesan validasi --}}
    @if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    <form action="{{ route('checkout.store') }}"
        method="POST"
        onsubmit="return confirm('Confirm this payment?')">

        @csrf

        {{-- Metode dan barang yang akan dibeli --}}
        <input type="hidden" name="source"
            value="{{ $checkout['source'] }}">

        @if ($checkout['source'] === 'cart')

        @foreach ($checkout['cart_item_ids'] as $cartItemId)
        <input type="hidden" name="cart_item_ids[]"
            value="{{ $cartItemId }}">
        @endforeach

        @else

        <input type="hidden" name="listing_id"
            value="{{ $checkout['listing_id'] }}">

        @endif

        {{-- Informasi pengiriman --}}
        <h2>Shipping Information</h2>

        <label for="recipient_name">Recipient Name</label>
        <br>
        <input type="text" id="recipient_name"
            name="recipient_name"
            value="{{ old('recipient_name', auth()->user()->name) }}"
            required>

        <br><br>

        <label for="recipient_phone">Phone Number</label>
        <br>
        <input type="tel" id="recipient_phone"
            name="recipient_phone"
            value="{{ old('recipient_phone', auth()->user()->phone) }}"
            required>

        <br><br>

        <label for="shipping_address">Shipping Address</label>
        <br>
        <textarea id="shipping_address"
            name="shipping_address"
            rows="4"
            required>{{ old('shipping_address', auth()->user()->address) }}</textarea>

        <hr>

        {{-- Daftar barang --}}
        <h2>Order Items</h2>

        <p>Seller: {{ $checkout['seller']->username }}</p>

        <table border="1" cellpadding="10">

            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Product Name</th>
                    <th>Price</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($checkout['listings'] as $listing)
                <tr>
                    <td>
                        @if ($listing->image)
                        <img src="{{ asset('storage/' . $listing->image) }}"
                            width="100" alt="{{ $listing->name }}">
                        @else
                        No Photo
                        @endif
                    </td>

                    <td>{{ $listing->name }}</td>

                    <td>
                        Rp {{ number_format($listing->price, 0, ',', '.') }}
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
            Rp {{ number_format($checkout['subtotal'], 0, ',', '.') }}
        </p>

        <p>
            Shipping Fee:
            Rp {{ number_format($checkout['shipping_fee'], 0, ',', '.') }}
        </p>

        <h3>
            Total Payment:
            Rp {{ number_format($checkout['total'], 0, ',', '.') }}
        </h3>

        <p>Payment Method: Simulated Payment</p>

        <button type="submit">Pay Now</button>

    </form>

</body>

</html>