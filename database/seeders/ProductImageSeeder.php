<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProductImageSeeder extends Seeder
{
    public function run(): void
    {
        // Salin mockup ke storage/public/products jika belum ada
        $mockupDir  = base_path('mockup');
        $storageDir = storage_path('app/public/products');

        if (!File::exists($storageDir)) {
            File::makeDirectory($storageDir, 0755, true);
        }

        // Daftar file mockup yang ada
        $mockupFiles = [
            'j1.png', 'j2.png', 'j3.png', 'j4.png', 'j5.png',
            '1.jpeg', '2.jpeg', '3.jpeg', '4.jpeg',
            '5.jpeg', '6.jpeg', '7.jpeg', '8.jpeg', '9.jpeg',
        ];

        // Salin file mockup ke storage
        foreach ($mockupFiles as $file) {
            $src = $mockupDir . DIRECTORY_SEPARATOR . $file;
            $dst = $storageDir . DIRECTORY_SEPARATOR . $file;
            if (File::exists($src) && !File::exists($dst)) {
                File::copy($src, $dst);
            }
        }

        // Assign gambar ke setiap produk
        $products = Product::all()->keyBy('slug');

        // Pemetaan produk -> gambar mockup
        $productImages = [
            'armor-home-jersey-2026' => [
                ['file' => 'j1.png', 'type' => 'front',  'is_main' => true,  'sort' => 0],
                ['file' => 'j2.png', 'type' => 'back',   'is_main' => false, 'sort' => 1],
                ['file' => '1.jpeg', 'type' => 'detail', 'is_main' => false, 'sort' => 2],
                ['file' => '8.jpeg', 'type' => 'model',  'is_main' => false, 'sort' => 3],
            ],
            'armor-away-jersey-2026' => [
                ['file' => 'j3.png', 'type' => 'front',  'is_main' => true,  'sort' => 0],
                ['file' => 'j4.png', 'type' => 'back',   'is_main' => false, 'sort' => 1],
                ['file' => '2.jpeg', 'type' => 'detail', 'is_main' => false, 'sort' => 2],
                ['file' => '9.jpeg', 'type' => 'model',  'is_main' => false, 'sort' => 3],
            ],
            'armor-futsal-jersey-navy' => [
                ['file' => 'j5.png', 'type' => 'front',  'is_main' => true,  'sort' => 0],
                ['file' => 'j2.png', 'type' => 'back',   'is_main' => false, 'sort' => 1],
                ['file' => '3.jpeg', 'type' => 'detail', 'is_main' => false, 'sort' => 2],
                ['file' => '4.jpeg', 'type' => 'model',  'is_main' => false, 'sort' => 3],
            ],
            'armor-esports-jersey-black' => [
                ['file' => 'j4.png', 'type' => 'front',  'is_main' => true,  'sort' => 0],
                ['file' => 'j1.png', 'type' => 'back',   'is_main' => false, 'sort' => 1],
                ['file' => '5.jpeg', 'type' => 'detail', 'is_main' => false, 'sort' => 2],
                ['file' => '6.jpeg', 'type' => 'model',  'is_main' => false, 'sort' => 3],
            ],
        ];

        foreach ($productImages as $slug => $images) {
            $product = $products->get($slug);
            if (!$product) continue;

            // Hapus gambar lama
            $product->images()->delete();

            foreach ($images as $img) {
                // Cek apakah file ada di storage
                $filePath = 'products/' . $img['file'];
                if (!Storage::disk('public')->exists($filePath)) continue;

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $filePath,
                    'image_type' => $img['type'],
                    'is_main'    => $img['is_main'],
                    'sort_order' => $img['sort'],
                ]);
            }
        }
    }
}
