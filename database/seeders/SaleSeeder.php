<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $cashier = User::where('username', 'cashier')->firstOrFail();

        // Opening stock per product name (product_id null for Banana Cue).
        $opening = [
            'Coca-Cola 1.5L' => 48,
            'Coke Mismo 295ml' => 8,
            'Wilkins Distilled 1L' => 60,
            'San Mig Light 330ml' => 36,
            'Gatorade Blue Bolt 500ml' => 24,
            'Lucky Me! Pancit Canton Original' => 120,
            'Nissin Cup Noodles Seafood' => 40,
            'Argentina Corned Beef 150g' => 35,
            'Century Tuna Flakes in Oil 180g' => 42,
            'Ligo Sardines 155g' => 55,
            'Piattos Cheese 85g' => 50,
            'Nova Country Cheddar 78g' => 44,
            'Oishi Prawn Crackers 90g' => 6,
            'SkyFlakes Crackers 25g' => 90,
            'Gardenia Classic White Bread 600g' => 14,
            'Pandesal (per piece)' => 30,
            'Banana Cue (per stick)' => 12,
            'Siopao Asado' => 9,
            'Hotdog Sandwich' => 15,
            'Magnum Classic Ice Cream' => 20,
            'Fresh Eggs (per piece)' => 60,
            'Banana Lakatan (per kg)' => 18,
            'Kopiko Brown Coffee (twin pack)' => 80,
            'Safeguard Soap 90g' => 28,
            'Head & Shoulders Shampoo Sachet 12ml' => 4,
            'Surf Detergent Powder 65g' => 45,
            'Zonrox Bleach 250ml' => 22,
            'Marlboro Red (per stick)' => 40,
            'danny' => 1,
        ];

        $productsByName = Product::all()->keyBy('name');
        $running = $opening;

        foreach ($opening as $name => $qty) {
            $product = $productsByName->get($name);
            StockMovement::create([
                'product_id' => $product ? $product->id : null,
                'product_name' => $name,
                'type' => 'initial',
                'qty_change' => $qty,
                'stock_before' => 0,
                'stock_after' => $qty,
                'note' => 'Opening stock',
                'user_id' => null,
                'created_at' => $name === 'danny' ? '2026-12-04 12:25:00' : '2026-12-03 16:08:00',
                'updated_at' => $name === 'danny' ? '2026-12-04 12:25:00' : '2026-12-03 16:08:00',
            ]);
        }

        // [receipt, created_at UTC, cashier name, tendered, change, items [name, qty, unit_price]]
        $sales = [
            ['AQ-00001', '2026-12-01 00:42:00', 'Store Cashier', 10000, 3200, [['Kopiko Brown Coffee (twin pack)', 2, 1400], ['Pandesal (per piece)', 4, 500], ['SkyFlakes Crackers 25g', 2, 1000]]],
            ['AQ-00002', '2026-12-01 01:18:00', 'Store Cashier', 10000, 1800, [['Coke Mismo 295ml', 2, 2200], ['Piattos Cheese 85g', 1, 3800]]],
            ['AQ-00003', '2026-12-01 04:26:00', 'Store Cashier', 10000, 400, [['Lucky Me! Pancit Canton Original', 3, 1600], ['Wilkins Distilled 1L', 1, 2800], ['Banana Cue (per stick)', 1, 2000]]],
            ['AQ-00004', '2026-12-01 10:37:00', 'Store Administrator', 50000, 28800, [['Coca-Cola 1.5L', 1, 7500], ['Century Tuna Flakes in Oil 180g', 1, 5200], ['Gardenia Classic White Bread 600g', 1, 8500]]],
            ['AQ-00005', '2026-12-02 00:05:00', 'Store Cashier', 10000, 600, [['Kopiko Brown Coffee (twin pack)', 1, 1400], ['Siopao Asado', 2, 4000]]],
            ['AQ-00006', '2026-12-02 02:44:00', 'Store Cashier', 10000, 300, [['SkyFlakes Crackers 25g', 4, 1000], ['Coke Mismo 295ml', 1, 2200], ['Nova Country Cheddar 78g', 1, 3500]]],
            ['AQ-00007', '2026-12-02 05:12:00', 'Store Cashier', 20000, 7500, [['Nissin Cup Noodles Seafood', 2, 3500], ['Gatorade Blue Bolt 500ml', 1, 5500]]],
            ['AQ-00008', '2026-12-02 11:21:00', 'Store Administrator', 20000, 1500, [['Ligo Sardines 155g', 3, 2700], ['Lucky Me! Pancit Canton Original', 2, 1600], ['Fresh Eggs (per piece)', 6, 1200]]],
            ['AQ-00009', '2026-12-03 00:36:00', 'Store Cashier', 10000, 4200, [['Pandesal (per piece)', 6, 500], ['Kopiko Brown Coffee (twin pack)', 2, 1400]]],
            ['AQ-00010', '2026-12-03 03:08:00', 'Store Cashier', 20000, 4800, [['Piattos Cheese 85g', 2, 3800], ['Wilkins Distilled 1L', 2, 2800], ['SkyFlakes Crackers 25g', 2, 1000]]],
            ['AQ-00011', '2026-12-03 07:47:00', 'Store Cashier', 20000, 7100, [['Magnum Classic Ice Cream', 1, 7500], ['Oishi Prawn Crackers 90g', 1, 3200], ['Coke Mismo 295ml', 1, 2200]]],
            ['AQ-00012', '2026-12-03 10:54:00', 'Store Administrator', 50000, 23100, [['Century Tuna Flakes in Oil 180g', 2, 5200], ['Gardenia Classic White Bread 600g', 1, 8500], ['Banana Lakatan (per kg)', 1, 8000]]],
            ['AQ-00013', '2026-12-04 00:22:00', 'Store Cashier', 10000, 2100, [['Head & Shoulders Shampoo Sachet 12ml', 2, 800], ['Safeguard Soap 90g', 1, 4500], ['Surf Detergent Powder 65g', 2, 900]]],
            ['AQ-00014', '2026-12-04 04:18:00', 'Store Cashier', 20000, 5500, [['Hotdog Sandwich', 2, 4500], ['Gatorade Blue Bolt 500ml', 1, 5500]]],
            ['AQ-00015', '2026-12-04 08:39:00', 'Store Cashier', 20000, 9200, [['Lucky Me! Pancit Canton Original', 4, 1600], ['SkyFlakes Crackers 25g', 3, 1000], ['Kopiko Brown Coffee (twin pack)', 1, 1400]]],
            ['AQ-00016', '2026-12-04 12:08:00', 'Store Administrator', 20000, 700, [['San Mig Light 330ml', 2, 6000], ['Nova Country Cheddar 78g', 1, 3500], ['Piattos Cheese 85g', 1, 3800]]],
            ['AQ-00017', '2026-12-05 00:51:00', 'Store Cashier', 10000, 1200, [['Kopiko Brown Coffee (twin pack)', 2, 1400], ['Pandesal (per piece)', 4, 500], ['Banana Cue (per stick)', 2, 2000]]],
            ['AQ-00018', '2026-12-05 02:27:00', 'Store Cashier', 20000, 25400, [['Coca-Cola 1.5L', 2, 7500], ['Piattos Cheese 85g', 2, 3800], ['SkyFlakes Crackers 25g', 2, 1000]]],
            ['AQ-00019', '2026-12-05 05:34:00', 'Store Cashier', 20000, 9700, [['Nissin Cup Noodles Seafood', 1, 3500], ['Wilkins Distilled 1L', 1, 2800], ['Siopao Asado', 1, 4000]]],
            ['AQ-00020', '2026-12-05 11:46:00', 'Store Cashier', 20000, 1500, [['Ligo Sardines 155g', 2, 2700], ['Lucky Me! Pancit Canton Original', 3, 1600], ['Fresh Eggs (per piece)', 4, 1200], ['Zonrox Bleach 250ml', 1, 3500]]],
            ['AQ-00021', '2026-12-05 14:31:00', 'Store Administrator', null, null, [['Coca-Cola 1.5L', 1, 7500]]],
        ];

        foreach ($sales as [$receipt, $createdAt, $cashierName, $tendered, $change, $items]) {
            $user = $cashierName === 'Store Administrator' ? $admin : $cashier;
            $total = 0;
            $itemCount = 0;
            foreach ($items as [$name, $qty, $price]) {
                $total += $qty * $price;
                $itemCount += $qty;
            }

            $sale = Sale::create([
                'receipt_no' => $receipt,
                'user_id' => $user->id,
                'cashier_name' => $cashierName,
                'payment_method' => 'Cash',
                'subtotal' => $total,
                'total' => $total,
                'amount_tendered' => $tendered,
                'change_given' => $change,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            foreach ($items as [$name, $qty, $price]) {
                $product = $productsByName->get($name);
                $sale->items()->create([
                    'product_id' => $product ? $product->id : null,
                    'product_name' => $name,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    // Cost snapshot: the catalog product's cost, or ₱8.00 for
                    // Banana Cue (no longer in the catalog) so the seeded
                    // gross profit matches the live system (₱924.00).
                    'cost_price' => $product ? (int) $product->cost_price : 800,
                    'line_total' => $qty * $price,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $before = $running[$name];
                $after = $before - $qty;
                $running[$name] = $after;

                StockMovement::create([
                    'product_id' => $product ? $product->id : null,
                    'product_name' => $name,
                    'type' => 'sale',
                    'qty_change' => -$qty,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'note' => $receipt === 'AQ-00021' ? 'Receipt ' . $receipt : 'Sample sale · Receipt ' . $receipt,
                    'user_id' => $user->id,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }

            AuditLog::create([
                'user_id' => $user->id,
                'name' => $cashierName,
                'role' => $cashierName === 'Store Administrator' ? 'admin' : 'cashier',
                'action' => 'Completed sale',
                'details' => 'Receipt ' . $receipt . ' · ' . $itemCount . ' items · ' . format_peso($total),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }
    }
}
