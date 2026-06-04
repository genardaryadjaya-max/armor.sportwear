<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('mainImage');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->paginate(15)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = [
            'football' => 'Football Jersey',
            'futsal'   => 'Futsal Jersey',
            'esports'  => 'Esports Jersey',
            'training' => 'Training Jersey',
        ];
        $imageTypes = ['front', 'back', 'detail', 'model', 'other'];

        return view('admin.products.create', compact('categories', 'imageTypes'));
    }

    public function store(StoreProductRequest $request)
    {
        // Generate slug
        $slug = $request->slug ?: Str::slug($request->name);
        // Pastikan slug unik
        $slugBase = $slug;
        $i = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $i++;
        }

        $product = Product::create([
            'name'             => $request->name,
            'slug'             => $slug,
            'category'         => $request->category,
            'description'      => $request->description,
            'base_price'       => $request->base_price,
            'custom_price'     => $request->custom_price ?? 15000,
            'material'         => $request->material,
            'care_instruction' => $request->care_instruction,
            'size_guide'       => $request->size_guide,
            'is_active'        => $request->boolean('is_active', true),
        ]);

        // Upload gambar produk
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path     = $image->store('products', 'public');
                $type     = $request->image_types[$index] ?? 'other';
                $isMain   = ($request->main_image_index == $index);

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'image_type' => $type,
                    'is_main'    => $isMain,
                    'sort_order' => $index,
                ]);
            }

            // Jika tidak ada yang ditandai main, set gambar pertama sebagai main
            if (!$request->filled('main_image_index')) {
                $product->images()->first()?->update(['is_main' => true]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', "Produk '{$product->name}' berhasil ditambahkan.");
    }

    public function edit(Product $product)
    {
        $product->load('images');
        $categories = [
            'football' => 'Football Jersey',
            'futsal'   => 'Futsal Jersey',
            'esports'  => 'Esports Jersey',
            'training' => 'Training Jersey',
        ];
        $imageTypes = ['front', 'back', 'detail', 'model', 'other'];

        return view('admin.products.edit', compact('product', 'categories', 'imageTypes'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $slug = $request->slug ?: Str::slug($request->name);
        // Pastikan slug unik selain produk ini
        $slugBase = $slug;
        $i = 1;
        while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
            $slug = $slugBase . '-' . $i++;
        }

        $product->update([
            'name'             => $request->name,
            'slug'             => $slug,
            'category'         => $request->category,
            'description'      => $request->description,
            'base_price'       => $request->base_price,
            'custom_price'     => $request->custom_price ?? 15000,
            'material'         => $request->material,
            'care_instruction' => $request->care_instruction,
            'size_guide'       => $request->size_guide,
            'is_active'        => $request->boolean('is_active', true),
        ]);

        // Upload gambar baru jika ada
        if ($request->hasFile('images')) {
            $currentCount = $product->images()->count();
            foreach ($request->file('images') as $index => $image) {
                $path   = $image->store('products', 'public');
                $type   = $request->image_types[$index] ?? 'other';
                $isMain = ($request->main_image_index == $index);

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'image_type' => $type,
                    'is_main'    => $isMain,
                    'sort_order' => $currentCount + $index,
                ]);
            }
        }

        // Set gambar utama jika dipilih dari gambar yang ada
        if ($request->filled('set_main_image')) {
            $product->images()->update(['is_main' => false]);
            ProductImage::find($request->set_main_image)?->update(['is_main' => true]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', "Produk '{$product->name}' berhasil diperbarui.");
    }

    public function destroy(Product $product)
    {
        // Hapus gambar dari storage
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        $product->images()->delete();
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Hapus satu gambar produk
     */
    public function destroyImage(ProductImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $productId = $image->product_id;
        $image->delete();

        // Jika tidak ada main image, set gambar pertama sebagai main
        $product = Product::find($productId);
        if ($product && !$product->images()->where('is_main', true)->exists()) {
            $product->images()->orderBy('sort_order')->first()?->update(['is_main' => true]);
        }

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}
