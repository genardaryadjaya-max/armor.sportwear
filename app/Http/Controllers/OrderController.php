<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentProofRequest;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Tampilkan detail order berdasarkan invoice number (publik dengan link)
     */
    public function show(string $invoiceNumber)
    {
        $order = Order::where('invoice_number', $invoiceNumber)
            ->with(['items.product.images', 'items.badge'])
            ->firstOrFail();

        // Jika user login, pastikan order miliknya (kecuali admin)
        if (auth()->check() && !auth()->user()->isAdmin()) {
            if ($order->user_id && $order->user_id !== auth()->id()) {
                abort(403);
            }
        }

        return view('orders.show', compact('order'));
    }

    /**
     * Upload bukti pembayaran
     */
    public function uploadPayment(PaymentProofRequest $request, string $invoiceNumber)
    {
        $order = Order::where('invoice_number', $invoiceNumber)->firstOrFail();

        // Pastikan hanya user pemilik order yang bisa upload
        if (auth()->check() && $order->user_id && $order->user_id !== auth()->id()) {
            abort(403);
        }

        // Simpan file bukti pembayaran ke storage/payments
        $path = $request->file('payment_proof')->store('payments', 'public');

        $order->update([
            'payment_proof'  => $path,
            'payment_status' => 'waiting_confirmation',
            'order_status'   => 'waiting_confirmation',
        ]);

        return redirect()->route('orders.show', $invoiceNumber)
            ->with('success', 'Bukti pembayaran berhasil diupload. Pesanan kamu akan dikonfirmasi segera!');
    }

    /**
     * Daftar order milik customer yang login
     */
    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('orders.my-orders', compact('orders'));
    }

    /**
     * Detail order customer yang login
     */
    public function myOrderDetail(string $invoiceNumber)
    {
        $order = Order::where('invoice_number', $invoiceNumber)
            ->where('user_id', auth()->id())
            ->with(['items.product.images', 'items.badge'])
            ->firstOrFail();

        return view('orders.show', compact('order'));
    }
}
