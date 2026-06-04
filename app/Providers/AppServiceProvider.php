<?php

namespace App\Providers;

use App\Models\Cart;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Bagikan cart count ke semua view agar badge navbar selalu update
        View::composer('*', function ($view) {
            try {
                if (auth()->check()) {
                    $cart = Cart::where('user_id', auth()->id())
                        ->withCount('items')
                        ->first();
                } else {
                    $cart = Cart::where('session_id', session()->getId())
                        ->withCount('items')
                        ->first();
                }
                $cartCount = $cart ? $cart->items_count : 0;
            } catch (\Exception $e) {
                $cartCount = 0;
            }
            $view->with('cartCount', $cartCount);
        });
    }
}
