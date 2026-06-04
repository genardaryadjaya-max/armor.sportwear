<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@gadjersey.test'],
            [
                'name'     => 'Admin Armor',
                'password' => Hash::make('password'),
                'phone'    => '081234567890',
                'role'     => 'admin',
            ]
        );

        // Customer dummy
        User::updateOrCreate(
            ['email' => 'customer@gadjersey.test'],
            [
                'name'     => 'Customer Dummy',
                'password' => Hash::make('password'),
                'phone'    => '089876543210',
                'role'     => 'customer',
            ]
        );
    }
}
