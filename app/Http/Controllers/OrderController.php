<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Menampilkan riwayat pembelian
    public function purchases(Request $request)
    {
        $orders = $request->user()
            ->purchases()
            ->with(['seller', 'orderItems'])
            ->latest()
            ->paginate(10);

        return view('orders.purchases', compact('orders'));
    }

    // Menampilkan riwayat penjualan
    public function sales(Request $request)
    {
        $orders = $request->user()
            ->sales()
            ->with(['buyer', 'orderItems'])
            ->latest()
            ->paginate(10);

        return view('orders.sales', compact('orders'));
    }

    // Menampilkan detail transaksi
    public function show(Request $request, Order $order)
    {
        $userId = $request->user()->id;

        abort_unless(
            $order->buyer_id == $userId ||
            $order->seller_id == $userId,
            403
        );

        $order->load(['buyer', 'seller', 'orderItems']);

        return view('orders.show', compact('order'));
    }

    // Mengonfirmasi pengiriman oleh seller
    public function ship(Request $request, Order $order)
    {
        DB::transaction(function () use ($request, $order) {

            $order = Order::lockForUpdate()
                ->findOrFail($order->id);

            // Memastikan pengguna adalah seller
            abort_unless(
                $order->seller_id == $request->user()->id,
                403
            );

            // Memastikan transaksi sudah dibayar
            abort_unless($order->status === 'paid', 409);

            $order->status = 'shipped';
            $order->shipped_at = now();

            $order->save();
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order shipped successfully.');
    }

    // Mengonfirmasi penerimaan barang oleh buyer
    public function complete(Request $request, Order $order)
    {
        DB::transaction(function () use ($request, $order) {

            $order = Order::lockForUpdate()
                ->findOrFail($order->id);

            // Memastikan pengguna adalah buyer
            abort_unless(
                $order->buyer_id == $request->user()->id,
                403
            );

            // Memastikan barang sudah dikirim
            abort_unless($order->status === 'shipped', 409);

            $order->status = 'completed';
            $order->completed_at = now();

            $order->save();
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order completed successfully.');
    }
}