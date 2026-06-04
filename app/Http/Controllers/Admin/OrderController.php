<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        // Search berdasarkan invoice atau nama customer
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        // Filter status order
        if ($request->filled('order_status')) {
            $query->where('order_status', $request->order_status);
        }

        // Filter status pembayaran
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->paginate(20)->withQueryString();

        $orderStatuses = [
            'pending_payment'      => 'Menunggu Pembayaran',
            'waiting_confirmation' => 'Menunggu Konfirmasi',
            'paid'                 => 'Pembayaran Dikonfirmasi',
            'processing'           => 'Sedang Diproses',
            'shipped'              => 'Dikirim',
            'completed'            => 'Selesai',
            'cancelled'            => 'Dibatalkan',
        ];

        $paymentStatuses = [
            'unpaid'               => 'Belum Bayar',
            'waiting_confirmation' => 'Menunggu Konfirmasi',
            'paid'                 => 'Lunas',
            'rejected'             => 'Ditolak',
        ];

        return view('admin.orders.index', compact('orders', 'orderStatuses', 'paymentStatuses'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product.images', 'items.badge', 'user']);

        $orderStatuses = [
            'pending_payment'      => 'Menunggu Pembayaran',
            'waiting_confirmation' => 'Menunggu Konfirmasi',
            'paid'                 => 'Pembayaran Dikonfirmasi',
            'processing'           => 'Sedang Diproses',
            'shipped'              => 'Dikirim',
            'completed'            => 'Selesai',
            'cancelled'            => 'Dibatalkan',
        ];

        $paymentStatuses = [
            'unpaid'               => 'Belum Bayar',
            'waiting_confirmation' => 'Menunggu Konfirmasi',
            'paid'                 => 'Lunas',
            'rejected'             => 'Ditolak',
        ];

        return view('admin.orders.show', compact('order', 'orderStatuses', 'paymentStatuses'));
    }

    /**
     * Update status order
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status'    => ['required', 'in:pending_payment,waiting_confirmation,paid,processing,shipped,completed,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);

        $data = [
            'order_status' => $request->order_status,
        ];

        // Jika tracking number diisi atau status dikirim (shipped)
        if ($request->has('tracking_number')) {
            $data['tracking_number'] = $request->tracking_number;
        }

        if ($request->order_status === 'shipped') {
            $data['shipped_at'] = $order->shipped_at ?: now();
        }

        $order->update($data);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Update status pembayaran
     */
    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => ['required', 'in:unpaid,waiting_confirmation,paid,rejected'],
        ]);

        $data = ['payment_status' => $request->payment_status];

        // Jika konfirmasi pembayaran, update juga order status ke paid
        if ($request->payment_status === 'paid') {
            $data['order_status'] = 'paid';
        } elseif ($request->payment_status === 'rejected') {
            $data['order_status'] = 'pending_payment';
        }

        $order->update($data);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    /**
     * Tampilkan halaman print invoice
     */
    public function printInvoice(Order $order)
    {
        $order->load(['items.product', 'items.badge', 'user']);
        return view('admin.orders.invoice', compact('order'));
    }
}
