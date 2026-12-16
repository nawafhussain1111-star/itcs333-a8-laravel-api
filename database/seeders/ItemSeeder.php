<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 1.50, 'stock' => 120],
            ['name' => 'Pen', 'price' => 0.50, 'stock' => 300],
            ['name' => 'Backpack', 'price' => 18.00, 'stock' => 25],
            ['name' => 'Calculator', 'price' => 12.75, 'stock' => 40],
            ['name' => 'USB Flash Drive 64GB', 'price' => 6.90, 'stock' => 60],
            ['name' => 'Desk Lamp', 'price' => 9.25, 'stock' => 15],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
