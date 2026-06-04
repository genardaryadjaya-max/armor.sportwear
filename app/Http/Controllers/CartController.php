<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddCartRequest;
use App\Models\Badge;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Dapatkan atau buat cart untuk user/session saat ini
     */
    private function getOrCreateCart(): Cart
    {
        if (auth()->check()) {
            // User login: cari/buat cart by user_id
            return Cart::firstOrCreate(['user_id' => auth()->id()]);
        }

        // Guest: cari/buat cart by session_id
        $sessionId = session()->getId();
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    /**
     * Tampilkan halaman cart
     */
    public function index()
    {
        $cart = $this->getOrCreateCart();
        $items = $cart->items()->with(['product.images', 'badge'])->get();
        $totalPrice = $items->sum('subtotal');

        return view('cart.index', compact('cart', 'items', 'totalPrice'));
    }

    /**
     * Tambah item ke cart
     */
    public function add(AddCartRequest $request)
    {
        $product = Product::findOrFail($request->product_id);
        $badge   = $request->badge_id ? Badge::find($request->badge_id) : null;

        // Hitung harga
        $unitPrice   = $product->base_price;
        $customPrice = ($request->custom_name || $request->custom_number)
            ? $product->custom_price
            : 0;
        $badgePrice = $badge ? $badge->price : 0;
        $quantity   = $request->quantity;
        $subtotal   = ($unitPrice + $customPrice + $badgePrice) * $quantity;

        $cart = $this->getOrCreateCart();

        // Tambah item baru (tidak merge untuk memungkinkan custom berbeda)
        CartItem::create([
            'cart_id'       => $cart->id,
            'product_id'    => $product->id,
            'badge_id'      => $badge?->id,
            'custom_name'   => $request->custom_name,
            'custom_number' => $request->custom_number,
            'size'          => $request->size,
            'quantity'      => $quantity,
            'unit_price'    => $unitPrice,
            'custom_price'  => $customPrice,
            'badge_price'   => $badgePrice,
            'subtotal'      => $subtotal,
            'note'          => $request->note,
        ]);

        return redirect()->route('cart.index')
            ->with('success', 'Jersey berhasil ditambahkan ke cart!');
    }

    /**
     * Update quantity item cart
     */
    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        // Pastikan item milik cart user ini
        $cart = $this->getOrCreateCart();
        if ($cartItem->cart_id !== $cart->id) {
            abort(403);
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->subtotal = ($cartItem->unit_price + $cartItem->custom_price + $cartItem->badge_price)
            * $request->quantity;
        $cartItem->save();

        return redirect()->route('cart.index')
            ->with('success', 'Jumlah item berhasil diperbarui.');
    }

    /**
     * Hapus item dari cart
     */
    public function remove(CartItem $cartItem)
    {
        $cart = $this->getOrCreateCart();
        if ($cartItem->cart_id !== $cart->id) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Item berhasil dihapus dari cart.');
    }

    /**
     * Hitung total item cart (untuk badge navbar) - dipanggil via view composer
     */
    public static function cartCount(): int
    {
        if (auth()->check()) {
            $cart = Cart::where('user_id', auth()->id())->first();
        } else {
            $cart = Cart::where('session_id', session()->getId())->first();
        }

        return $cart ? $cart->items->sum('quantity') : 0;
    }
}
