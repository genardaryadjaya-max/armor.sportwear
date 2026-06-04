<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama dengan produk unggulan
     */
    public function index()
    {
        // Ambil 4 produk unggulan (aktif, diurutkan terbaru)
        $featuredProducts = Product::active()
            ->with(['images' => fn($q) => $q->where('is_main', true)])
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('featuredProducts'));
    }
}
