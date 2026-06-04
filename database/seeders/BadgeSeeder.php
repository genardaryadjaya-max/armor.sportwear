<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            ['name' => 'No Badge',          'price' => 0,     'is_active' => true],
            ['name' => 'League Badge',       'price' => 5000,  'is_active' => true],
            ['name' => 'Tournament Badge',   'price' => 7000,  'is_active' => true],
            ['name' => 'Sponsor Badge',      'price' => 10000, 'is_active' => true],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['name' => $badge['name']], $badge);
        }
    }
}
