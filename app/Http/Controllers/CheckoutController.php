<?php

namespace App\Http\Controllers;

use App\Services\CheckoutService;
use Illuminate\Http\Request;
use App\Models\Order;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index(Request $request, CheckoutService $checkoutService)
    {
        // Validasi metode pembelian dan barang yang dipilih
        $validated = $request->validate([
            'source' => 'required|in:cart,buy_now',

            'cart_item_ids' => 'required_if:source,cart|prohibited_unless:source,cart|array|min:1',
            'cart_item_ids.*' => 'required|integer|distinct',

            'listing_id' => 'required_if:source,buy_now|prohibited_unless:source,buy_now|integer',
        ]);

        // Mengambil data dan menghitung ringkasan checkout
        $checkout = $checkoutService->preview(
            $request->user(),
            $validated
        );

        return view('checkout.index', compact('checkout'));
    }
    // Memproses pembayaran
    public function store(Request $request, CheckoutService $checkoutService)
    {
        // Validasi data checkout dan pengiriman
        $validated = $request->validate([
            'source' => 'required|in:cart,buy_now',

            'cart_item_ids' => 'required_if:source,cart|prohibited_unless:source,cart|array|min:1',
            'cart_item_ids.*' => 'required|integer|distinct',

            'listing_id' => 'required_if:source,buy_now|prohibited_unless:source,buy_now|integer',

            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:2000',
        ]);

        // Menjalankan transaksi pembayaran
        $order = $checkoutService->pay(
            $request->user(),
            $validated
        );

        return redirect()
            ->route('checkout.success', $order);
    }

    // Menampilkan hasil pembayaran
    public function success(Request $request, Order $order)
    {
        // Memastikan order milik pengguna yang sedang login
        abort_if(
            $order->buyer_id != $request->user()->id,
            403
        );

        // Mengambil detail pembelian dan informasi seller
        $order->load(['orderItems', 'seller']);

        return view('checkout.success', compact('order'));
    }
}
