<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // ← ВАЖНО добавить

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Парацетамол',
            'description' => 'Жаропонижающее средство',
            'price' => 120,
            'quantity' => 50,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Нурофен',
            'description' => 'Противовоспалительное средство',
            'price' => 280,
            'quantity' => 30,
            'image' => null,
        ]);

        Product::create([
            'name' => 'Витамин C',
            'description' => 'Поддержка иммунитета',
            'price' => 350,
            'quantity' => 40,
            'image' => null,
        ]);
    }
}