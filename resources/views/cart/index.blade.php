<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Shopping Cart - Lawasan</title>
</head>

<body>

    <h1>Shopping Cart</h1>

    <a href="{{ route('catalog.index') }}">Continue Shopping</a>

    <hr>

    {{-- Notifikasi keberhasilan --}}
    @if (session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
    @endif

    {{-- Tabel isi keranjang --}}
    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>Select</th>
                <th>Photo</th>
                <th>Product Name</th>
                <th>Seller</th>
                <th>Price</th>
                <th>Availability</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($cartItems as $cartItem)

            <tr>
                <td>
                    <input type="checkbox"
                        class="cart-checkbox"
                        name="cart_item_ids[]"
                        value="{{ $cartItem->id }}"
                        data-price="{{ $cartItem->listing->price }}"
                        data-seller="{{ $cartItem->listing->seller_id }}"
                        form="checkout-form"
                        @disabled($cartItem->listing->status !== 'active')>
                </td>
                <td>
                    @if ($cartItem->listing->image)
                    <img src="{{ asset('storage/' . $cartItem->listing->image) }}"
                        width="100" alt="{{ $cartItem->listing->name }}">
                    @else
                    No Photo
                    @endif
                </td>

                <td>{{ $cartItem->listing->name }}</td>

                <td>{{ $cartItem->listing->seller->username }}</td>

                <td>
                    Rp {{ number_format($cartItem->listing->price, 0, ',', '.') }}
                </td>

                <td>
                    @if ($cartItem->listing->status === 'active')
                    <span style="color: green;">Available</span>
                    @else
                    <span style="color: red;">Unavailable</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('cart.destroy', $cartItem) }}"
                        method="POST"
                        onsubmit="return confirm('Remove this product from cart?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit">Remove</button>

                    </form>
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="7">Your cart is empty.</td>
            </tr>

            @endforelse

        </tbody>

    </table>
    <hr>

    <p>Selected Items: <span id="selected-count">0</span></p>

    <h3>Subtotal: <span id="subtotal">Rp 0</span></h3>

    <p id="cart-warning" style="color: red;"></p>

    <form id="checkout-form"
        action="{{ route('checkout.index') }}"
        method="GET">

        <input type="hidden" name="source" value="cart">

        <button type="submit" id="checkout-button" disabled>
            Checkout
        </button>

    </form>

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

            checkboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    subtotal += Number(checkbox.dataset.price);
                    count++;
                }
            });

            selectedCount.textContent = count;

            subtotalElement.textContent =
                'Rp ' + subtotal.toLocaleString('id-ID');

            // Mengaktifkan tombol jika ada barang yang dipilih
            checkoutButton.disabled = count === 0;
        }

        // Memastikan barang yang dipilih berasal dari seller yang sama
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {

                const selected = document.querySelectorAll(
                    '.cart-checkbox:checked'
                );

                const sellers = new Set(
                    Array.from(selected).map(item => item.dataset.seller)
                );

                if (sellers.size > 1) {
                    this.checked = false;

                    warning.textContent =
                        'You can only checkout products from the same seller.';
                } else {
                    warning.textContent = '';
                }

                updateSubtotal();
            });
        });

        updateSubtotal();
    </script>

</body>

</html>