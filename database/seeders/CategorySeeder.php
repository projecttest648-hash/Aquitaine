<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Drinks', 'Snacks', 'Bread & Bakery', 'Noodles', 'Fresh & Produce', 'Ready-to-Eat', 'Canned Goods', 'Personal Care', 'Household'] as $name) {
            Category::create(['name' => $name]);
        }
    }
}
