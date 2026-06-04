<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'             => 'Armor Home Jersey 2026',
                'slug'             => 'armor-home-jersey-2026',
                'category'         => 'football',
                'description'      => 'Jersey kandang resmi Armor Sportwear musim 2026. Dibuat dari bahan polyester premium grade dengan teknologi moisture-wicking yang menjaga kenyamanan selama pertandingan. Desain modern dengan aksen navy dan putih yang elegan.',
                'base_price'       => 120000,
                'custom_price'     => 15000,
                'material'         => '100% Polyester Premium Moisture-Wicking',
                'care_instruction' => "Cuci dengan air dingin (maks 30°C).\nJangan gunakan pemutih.\nJangan diperas berlebihan.\nKeringkan di tempat teduh.\nSetrika dengan suhu rendah jika diperlukan.",
                'size_guide'       => "S  : Lingkar dada 88-96cm, Panjang 67cm\nM  : Lingkar dada 96-104cm, Panjang 69cm\nL  : Lingkar dada 104-112cm, Panjang 71cm\nXL : Lingkar dada 112-120cm, Panjang 73cm\nXXL: Lingkar dada 120-128cm, Panjang 75cm\n3XL: Lingkar dada 128-136cm, Panjang 77cm",
                'is_active'        => true,
            ],
            [
                'name'             => 'Armor Away Jersey 2026',
                'slug'             => 'armor-away-jersey-2026',
                'category'         => 'football',
                'description'      => 'Jersey tandang Armor Sportwear musim 2026. Tampil mencolok dengan kombinasi warna abu muda dan kuning signature. Bahan ringan dan fleksibel untuk pergerakan maksimal di lapangan.',
                'base_price'       => 120000,
                'custom_price'     => 15000,
                'material'         => '100% Polyester Premium Lightweight',
                'care_instruction' => "Cuci dengan air dingin (maks 30°C).\nJangan gunakan pemutih.\nJangan diperas berlebihan.\nKeringkan di tempat teduh.",
                'size_guide'       => "S  : Lingkar dada 88-96cm, Panjang 67cm\nM  : Lingkar dada 96-104cm, Panjang 69cm\nL  : Lingkar dada 104-112cm, Panjang 71cm\nXL : Lingkar dada 112-120cm, Panjang 73cm\nXXL: Lingkar dada 120-128cm, Panjang 75cm\n3XL: Lingkar dada 128-136cm, Panjang 77cm",
                'is_active'        => true,
            ],
            [
                'name'             => 'Armor Futsal Jersey Navy',
                'slug'             => 'armor-futsal-jersey-navy',
                'category'         => 'futsal',
                'description'      => 'Jersey futsal Armor dengan warna navy gelap yang elegan. Desain sporty dengan sirkulasi udara optimal. Cocok untuk tim futsal, kelas, maupun komunitas. Tersedia custom nama dan nomor punggung.',
                'base_price'       => 100000,
                'custom_price'     => 15000,
                'material'         => '95% Polyester, 5% Spandex - Breathable Mesh',
                'care_instruction' => "Cuci dengan air dingin (maks 30°C).\nJangan gunakan pemutih.\nJangan diperas berlebihan.\nKeringkan di tempat teduh.",
                'size_guide'       => "S  : Lingkar dada 86-94cm, Panjang 66cm\nM  : Lingkar dada 94-102cm, Panjang 68cm\nL  : Lingkar dada 102-110cm, Panjang 70cm\nXL : Lingkar dada 110-118cm, Panjang 72cm\nXXL: Lingkar dada 118-126cm, Panjang 74cm\n3XL: Lingkar dada 126-134cm, Panjang 76cm",
                'is_active'        => true,
            ],
            [
                'name'             => 'Armor Esports Jersey Black',
                'slug'             => 'armor-esports-jersey-black',
                'category'         => 'esports',
                'description'      => 'Jersey esports premium Armor dengan desain tech-futuristic. Bahan ringan dan breathable untuk kenyamanan saat gaming marathon. Tersedia custom nama ID, nomor, dan badge tim. Pilihan terbaik untuk turnamen esports dan event gaming.',
                'base_price'       => 110000,
                'custom_price'     => 15000,
                'material'         => '100% Polyester Ultra-Light Performance',
                'care_instruction' => "Cuci tangan dengan lembut.\nAir dingin, deterjen lembut.\nJangan diperas berlebihan.\nKeringkan di tempat teduh.",
                'size_guide'       => "S  : Lingkar dada 86-94cm, Panjang 66cm\nM  : Lingkar dada 94-102cm, Panjang 68cm\nL  : Lingkar dada 102-110cm, Panjang 70cm\nXL : Lingkar dada 110-118cm, Panjang 72cm\nXXL: Lingkar dada 118-126cm, Panjang 74cm\n3XL: Lingkar dada 126-134cm, Panjang 76cm",
                'is_active'        => true,
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
