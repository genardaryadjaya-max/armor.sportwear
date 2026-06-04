<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Daftar produk dengan filter, search, dan sort
     */
    public function index(Request $request)
    {
        $query = Product::active()->with(['images' => fn($q) => $q->where('is_main', true)]);

        // Filter kategori
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Search nama produk
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sort harga
        switch ($request->get('sort', 'latest')) {
            case 'price_asc':
                $query->orderBy('base_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('base_price', 'desc');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = [
            'football' => 'Football Jersey',
            'futsal'   => 'Futsal Jersey',
            'esports'  => 'Esports Jersey',
            'training' => 'Training Jersey',
        ];

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Detail produk jersey
     */
    public function show(string $slug)
    {
        $product = Product::active()
            ->where('slug', $slug)
            ->with('images')
            ->firstOrFail();

        // Ambil badge aktif untuk pilihan
        $badges = Badge::active()->get();

        $sizes = ['S', 'M', 'L', 'XL', 'XXL', '3XL'];

        return view('products.show', compact('product', 'badges', 'sizes'));
    }
}
