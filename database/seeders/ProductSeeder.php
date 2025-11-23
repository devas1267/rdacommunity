<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
    'name' => 'Starter Package',
    'price' => 250000,
    'description' => 'Paket awal untuk member baru',
    'commissionable_value' => 250000
]);


        Product::create([
    'name' => 'Starter Package',
    'price' => 250000,
    'description' => 'Paket awal untuk member baru',
    'commissionable_value' => 500000
]);


        Product::create([
    'name' => 'Starter Package',
    'price' => 250000,
    'description' => 'Paket awal untuk member baru',
    'commissionable_value' => 750000
]);

    }
}
