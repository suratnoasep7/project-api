<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create test users
        User::factory(5)->create();

        // Create products
        Product::factory(20)->create();
        Product::factory(5)->active()->inStock()->create();
        Product::factory(3)->inactive()->create();
    }
}
