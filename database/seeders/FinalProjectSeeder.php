<?php

namespace Database\Seeders;

use App\Models\FinalProjectCustomer;
use App\Models\FinalProjectProduct;
use Illuminate\Database\Seeder;

class FinalProjectSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Coffee', 'price' => '3.50', 'stock_quantity' => 40],
            ['name' => 'Notebook', 'price' => '5.00', 'stock_quantity' => 25],
        ] as $product) {
            FinalProjectProduct::query()->updateOrCreate(['name' => $product['name']], $product);
        }

        FinalProjectCustomer::query()->updateOrCreate(
            ['email' => 'customer@example.com'],
            ['full_name' => 'Sample Customer', 'email' => 'customer@example.com', 'phone' => '555-0100'],
        );
    }
}
