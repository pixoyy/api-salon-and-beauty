<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'user',
            'email' => 'user@gmail.com',
            'phone' => '081234567890',
            'password' => bcrypt('test123'),
        ]);

        User::create([
            'name' => 'vania',
            'email' => 'vania@gmail.com',
            'phone' => '081234567891',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'Luna Citra',
            'email' => 'luna.citra@example.com',
            'phone' => '081234567892',
            'password' => bcrypt('password123'),
        ]);

        $this->call([
            StylistSeeder::class,
            ServiceSeeder::class,
            DiscountSeeder::class,
            BookingSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}
