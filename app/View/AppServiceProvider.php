<?php

namespace App\View;

use App\Models\Cart;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Bagikan cart count ke semua view agar badge navbar selalu update
        View::composer('*', function ($view) {
            if (auth()->check()) {
                $cart = Cart::where('user_id', auth()->id())->withCount('items')->first();
            } else {
                $cart = Cart::where('session_id', session()->getId())->withCount('items')->first();
            }
            $cartCount = $cart ? $cart->items_count : 0;
            $view->with('cartCount', $cartCount);
        });
    }

    public function register(): void {}
}
