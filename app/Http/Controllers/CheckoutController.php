<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Tampilkan halaman checkout (hanya untuk user yang login)
     */
    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())
            ->with(['items.product', 'items.badge'])
            ->first();

        // Redirect ke products jika cart kosong
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('products.index')
                ->with('error', 'Cart kamu kosong. Pilih jersey dulu!');
        }

        $user      = auth()->user();
        $totalPrice = $cart->items->sum('subtotal');

        return view('checkout.index', compact('cart', 'user', 'totalPrice'));
    }

    /**
     * Proses checkout dan buat order
     */
    public function store(CheckoutRequest $request)
    {
        $cart = Cart::where('user_id', auth()->id())
            ->with(['items.product', 'items.badge'])
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Cart kamu kosong.');
        }

        $totalPrice = $cart->items->sum('subtotal');

        // Buat order dalam transaction untuk keamanan data
        $order = DB::transaction(function () use ($request, $cart, $totalPrice) {
            $order = Order::create([
                'user_id'        => auth()->id(),
                'invoice_number' => Order::generateInvoiceNumber(),
                'customer_name'  => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'address'        => $request->address,
                'city'           => $request->city,
                'province'       => $request->province,
                'postal_code'    => $request->postal_code,
                'note'           => $request->note,
                'total_price'    => $totalPrice,
                'order_status'   => 'pending_payment',
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
            ]);

            // Pindahkan setiap item dari cart ke order items
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $item->product_id,
                    'badge_id'      => $item->badge_id,
                    'product_name'  => $item->product->name,
                    'custom_name'   => $item->custom_name,
                    'custom_number' => $item->custom_number,
                    'size'          => $item->size,
                    'quantity'      => $item->quantity,
                    'unit_price'    => $item->unit_price,
                    'custom_price'  => $item->custom_price,
                    'badge_price'   => $item->badge_price,
                    'subtotal'      => $item->subtotal,
                    'note'          => $item->note,
                ]);
            }

            // Kosongkan dan hapus cart setelah checkout
            $cart->items()->delete();
            $cart->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order->invoice_number)
            ->with('success', "Order berhasil! Invoice: {$order->invoice_number}. Silakan upload bukti pembayaran.");
    }
}
