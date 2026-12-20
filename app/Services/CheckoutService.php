<?php

namespace App\Services;

use App\Models\User;
use App\Models\Listing;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    // Ongkos kirim tetap per order
    public const SHIPPING_FEE = 15000;

    // Menyiapkan informasi sebelum pembayaran
    public function preview(User $buyer, array $data, bool $lock = false): array
    {
        // Menentukan barang berdasarkan metode pembelian
        if ($data['source'] === 'cart') {

            $listingIds = $buyer->cartItems()
                ->whereIn('id', $data['cart_item_ids'])
                ->pluck('listing_id');

            // Memastikan semua barang berasal dari keranjang buyer
            abort_unless(
                $listingIds->count() === count($data['cart_item_ids']),
                422,
                'Invalid cart items.'
            );
        } else {

            // Pembelian melalui Buy Now
            $listingIds = collect([$data['listing_id']]);
        }

        // Mengambil informasi barang dari database
        $query = Listing::with(['seller', 'category'])
            ->whereIn('id', $listingIds)
            ->orderBy('id');

        // Mengunci barang ketika pembayaran diproses
        if ($lock) {
            $query->lockForUpdate();
        }

        $listings = $query->get();

        // Memastikan barang masih berada di keranjang buyer
        if ($lock && $data['source'] === 'cart') {
            $currentListingIds = $buyer->cartItems()
                ->whereIn('id', $data['cart_item_ids'])
                ->orderBy('id')
                ->lockForUpdate()
                ->pluck('listing_id');

            abort_unless(
                $currentListingIds->count() === $listingIds->count() &&
                    $listingIds->diff($currentListingIds)->isEmpty(),
                422,
                'Cart items have changed.'
            );
        }

        // Memastikan semua barang ditemukan
        abort_unless(
            $listings->isNotEmpty() &&
                $listings->count() === $listingIds->count(),
            422,
            'Product not found.'
        );

        // Validasi setiap barang
        foreach ($listings as $listing) {

            abort_unless(
                $listing->status === 'active',
                409,
                'One or more products are unavailable.'
            );

            abort_if(
                $listing->seller_id == $buyer->id,
                403,
                'You cannot purchase your own product.'
            );
        }

        // Memastikan seluruh barang berasal dari seller yang sama
        abort_if(
            $listings->unique('seller_id')->count() > 1,
            422,
            'Products must belong to the same seller.'
        );

        // Menghitung pembayaran dalam rupiah
        $subtotal = $listings->sum(
            fn($listing) => (int) $listing->price
        );

        $shippingFee = self::SHIPPING_FEE;
        $total = $subtotal + $shippingFee;

        // Memastikan total tidak melebihi kapasitas kolom database
        abort_if(
            $total > 9999999999,
            422,
            'Order total exceeds the allowed limit.'
        );

        // Mengembalikan ringkasan checkout
        return [
            'source' => $data['source'],
            'cart_item_ids' => $data['cart_item_ids'] ?? [],
            'listing_id' => $data['listing_id'] ?? null,
            'listings' => $listings,
            'seller' => $listings->first()->seller,
            'subtotal' => $subtotal,
            'shipping_fee' => $shippingFee,
            'total' => $total,
        ];
    }
    // Memproses simulasi pembayaran
    public function pay(User $buyer, array $data): Order
    {
        return DB::transaction(function () use ($buyer, $data) {

            // Validasi ulang dan mengunci barang
            $checkout = $this->preview($buyer, $data, true);

            // Membuat data order
            $order = new Order();

            $order->order_number = 'LAW-' . Str::upper(Str::random(16));
            $order->buyer_id = $buyer->id;
            $order->seller_id = $checkout['seller']->id;

            $order->recipient_name = $data['recipient_name'];
            $order->recipient_phone = $data['recipient_phone'];
            $order->shipping_address = $data['shipping_address'];

            $order->subtotal = $checkout['subtotal'];
            $order->shipping_fee = $checkout['shipping_fee'];
            $order->total = $checkout['total'];

            $order->status = 'paid';
            $order->paid_at = now();

            $order->save();

            // Membuat detail order dan memperbarui listing
            foreach ($checkout['listings'] as $listing) {

                $orderItem = new OrderItem();

                $orderItem->order_id = $order->id;
                $orderItem->listing_id = $listing->id;
                $orderItem->product_name = $listing->name;
                $orderItem->price = $listing->price;

                $orderItem->save();

                // Barang sudah berhasil dibeli
                $listing->status = 'sold';
                $listing->save();
            }

            // Menghapus barang yang dibeli dari keranjang buyer
            $buyer->cartItems()
                ->whereIn(
                    'listing_id',
                    $checkout['listings']->pluck('id')
                )
                ->delete();

            return $order;
        });
    }
}
