<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BulkOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES — semua orang bisa akses
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Produk
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Cart (guest & user)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{cartItem}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

// Bulk Order
Route::get('/bulk-order', [BulkOrderController::class, 'index'])->name('bulk-order.index');
Route::get('/bulk-order/download-template', [BulkOrderController::class, 'downloadTemplate'])->name('bulk-order.template');
Route::post('/bulk-order/preview-csv', [BulkOrderController::class, 'previewCsv'])->name('bulk-order.preview');
Route::post('/bulk-order/add-to-cart', [BulkOrderController::class, 'addToCart'])->name('bulk-order.add-to-cart');
Route::post('/bulk-order/checkout', [BulkOrderController::class, 'checkout'])->name('bulk-order.checkout');

// Order detail (publik via invoice link)
Route::get('/orders/{invoiceNumber}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/orders/{invoiceNumber}/upload-payment', [OrderController::class, 'uploadPayment'])->name('orders.upload-payment');

/*
|--------------------------------------------------------------------------
| CUSTOMER AUTH ROUTES — harus login sebagai customer
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Profile (dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard customer
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('my-orders');
    })->name('dashboard');

    // Checkout — harus login
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Order history customer
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my-orders');
    Route::get('/my-orders/{invoiceNumber}', [OrderController::class, 'myOrderDetail'])->name('my-orders.show');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES — harus login + role admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::get('/products', [Admin\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [Admin\ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [Admin\ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [Admin\ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [Admin\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [Admin\ProductController::class, 'destroy'])->name('products.destroy');
    Route::delete('/product-images/{image}', [Admin\ProductController::class, 'destroyImage'])->name('product-images.destroy');

    // Badges
    Route::get('/badges', [Admin\BadgeController::class, 'index'])->name('badges.index');
    Route::get('/badges/create', [Admin\BadgeController::class, 'create'])->name('badges.create');
    Route::post('/badges', [Admin\BadgeController::class, 'store'])->name('badges.store');
    Route::get('/badges/{badge}/edit', [Admin\BadgeController::class, 'edit'])->name('badges.edit');
    Route::put('/badges/{badge}', [Admin\BadgeController::class, 'update'])->name('badges.update');
    Route::delete('/badges/{badge}', [Admin\BadgeController::class, 'destroy'])->name('badges.destroy');

    // Orders
    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::put('/orders/{order}/payment-status', [Admin\OrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
    Route::get('/orders/{order}/print', [Admin\OrderController::class, 'printInvoice'])->name('orders.print');

    // Customers
    Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [Admin\CustomerController::class, 'show'])->name('customers.show');

    // Reports
    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [Admin\ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    Route::get('/reports/export-excel', [Admin\ReportController::class, 'exportExcel'])->name('reports.export-excel');
});

require __DIR__.'/auth.php';
