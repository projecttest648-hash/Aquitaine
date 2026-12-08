<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            // name, sku, barcode, category, cost, price, stock, reorder, archived
            ['Coca-Cola 1.5L', 'DRI-0001', '4800012001501', 'Drinks', 5200, 7500, 44, 12, false],
            ['Coke Mismo 295ml', 'DRI-0002', '4800012000290', 'Drinks', 1400, 2200, 4, 12, false],
            ['Wilkins Distilled 1L', 'DRI-0003', '4800012110001', 'Drinks', 1800, 2800, 56, 15, false],
            ['San Mig Light 330ml', 'DRI-0004', '4800012440330', 'Drinks', 4200, 6000, 34, 12, false],
            ['Gatorade Blue Bolt 500ml', 'DRI-0005', '4800012550500', 'Drinks', 3800, 5500, 22, 10, false],
            ['Lucky Me! Pancit Canton Original', 'NOO-0006', '4800012770065', 'Noodles', 1100, 1600, 108, 30, false],
            ['Nissin Cup Noodles Seafood', 'NOO-0007', '4800012771070', 'Noodles', 2400, 3500, 37, 12, false],
            ['Argentina Corned Beef 150g', 'CAN-0008', '4800012880150', 'Canned Goods', 4200, 5800, 35, 10, true],
            ['Century Tuna Flakes in Oil 180g', 'CAN-0009', '4800012881180', 'Canned Goods', 3800, 5200, 39, 10, true],
            ['Ligo Sardines 155g', 'CAN-0010', '4800012882155', 'Canned Goods', 1900, 2700, 50, 15, false],
            ['Piattos Cheese 85g', 'SNA-0011', '4800012990085', 'Snacks', 2600, 3800, 44, 15, false],
            ['Nova Country Cheddar 78g', 'SNA-0012', '4800012991078', 'Snacks', 2400, 3500, 42, 15, false],
            ['Oishi Prawn Crackers 90g', 'SNA-0013', '4800012992090', 'Snacks', 2200, 3200, 5, 15, false],
            ['SkyFlakes Crackers 25g', 'SNA-0014', '4800012993025', 'Snacks', 700, 1000, 77, 25, false],
            ['Gardenia Classic White Bread 600g', 'BRE-0015', '4800013100600', 'Bread & Bakery', 6200, 8500, 12, 6, false],
            ['Pandesal (per piece)', 'BRE-0016', '', 'Bread & Bakery', 250, 500, 16, 10, false],
            ['Siopao Asado', 'REA-0018', '', 'Ready-to-Eat', 2200, 4000, 6, 6, false],
            ['Hotdog Sandwich', 'REA-0019', '', 'Ready-to-Eat', 2500, 4500, 13, 6, false],
            ['Magnum Classic Ice Cream', 'SNA-0020', '4800013220100', 'Snacks', 5500, 7500, 19, 8, false],
            ['Fresh Eggs (per piece)', 'FRE-0021', '', 'Fresh & Produce', 800, 1200, 50, 20, false],
            ['Banana Lakatan (per kg)', 'FRE-0022', '', 'Fresh & Produce', 5500, 8000, 17, 5, true],
            ['Kopiko Brown Coffee (twin pack)', 'DRI-0023', '4800013330010', 'Drinks', 900, 1400, 72, 25, false],
            ['Safeguard Soap 90g', 'PER-0024', '4800013440090', 'Personal Care', 3200, 4500, 27, 10, false],
            ['Head & Shoulders Shampoo Sachet 12ml', 'PER-0025', '', 'Personal Care', 500, 800, 2, 20, false],
            ['Surf Detergent Powder 65g', 'HOU-0026', '', 'Household', 600, 900, 43, 15, false],
            ['Zonrox Bleach 250ml', 'HOU-0027', '4800013550250', 'Household', 2400, 3500, 21, 8, false],
            ['Marlboro Red (per stick)', 'HOU-0028', '', 'Household', 700, 1000, 40, 15, false],
            ['danny', 'DRI-0029', '', 'Drinks', 6700, 7000, 1, 10, true],
        ];

        foreach ($rows as [$name, $sku, $barcode, $category, $cost, $price, $stock, $reorder, $archived]) {
            Product::create([
                'name' => $name,
                'sku' => $sku,
                'barcode' => $barcode !== '' ? $barcode : null,
                'category_id' => Category::where('name', $category)->firstOrFail()->id,
                'cost_price' => $cost,
                'unit_price' => $price,
                'selling_price' => $price,
                'stock' => $stock,
                'reorder_point' => $reorder,
                'archived' => $archived,
            ]);
        }
    }
}
