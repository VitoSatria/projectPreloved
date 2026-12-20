<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    // Menampilkan isi keranjang pengguna
    public function index(Request $request)
    {
        $cartItems = $request->user()
            ->cartItems()
            ->with(['listing.seller', 'listing.category'])
            ->latest()
            ->get();

        return view('cart.index', compact('cartItems'));
    }

    // Menambahkan barang ke keranjang
    public function store(Request $request, Listing $listing)
    {
        DB::transaction(function () use ($request, $listing) {

            // Mengunci data barang selama proses penambahan
            $listing = Listing::lockForUpdate()
                ->findOrFail($listing->id);

            // Memastikan barang masih tersedia
            abort_unless(
                $listing->status === 'active',
                409,
                'This product is no longer available.'
            );

            // Mencegah pengguna membeli barang sendiri
            abort_if(
                $listing->seller_id == $request->user()->id,
                403,
                'You cannot add your own product to cart.'
            );

            // Menambahkan barang jika belum ada di keranjang
            $request->user()->cartItems()->firstOrCreate([
                'listing_id' => $listing->id,
            ]);
        });

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product added to cart successfully.');
    }
    // Menghapus barang dari keranjang
    public function destroy(Request $request, CartItem $cartItem)
    {
        // Memastikan keranjang milik pengguna yang sedang login
        abort_if(
            $cartItem->user_id != $request->user()->id,
            403
        );

        // Menghapus data dari keranjang
        $cartItem->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product removed from cart successfully.');
    }
}
