<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $products = DB::table('products')
            ->select('id', 'name')
            ->whereNull('volume_amount')
            ->orderBy('id')
            ->get();

        foreach ($products as $product) {
            if (preg_match('/(\d+(?:[.,]\d+)?)\s*(milligrams?|mg|milliliters?|ml|kilograms?|kg|grams?|g|liters?|litres?|l)\b/i', $product->name, $matches) === 1) {
                $amount = (float) str_replace(',', '.', $matches[1]);
                $unit = strtolower($matches[2]);

                if ($unit === 'mg' || str_starts_with($unit, 'milligram')) {
                    $unit = 'mg';
                } elseif ($unit === 'ml' || str_starts_with($unit, 'milliliter')) {
                    $unit = 'mL';
                } elseif ($unit === 'kg' || str_starts_with($unit, 'kilogram')) {
                    $amount *= 1000;
                    $unit = 'gram';
                } elseif ($unit === 'g' || str_starts_with($unit, 'gram')) {
                    $unit = 'gram';
                } else {
                    $unit = 'L';
                }

                DB::table('products')->where('id', $product->id)->update([
                    'volume_amount' => round($amount, 2),
                    'volume_unit' => $unit,
                ]);
            } elseif (preg_match('/\bper\s*kg\b/i', $product->name) === 1) {
                DB::table('products')->where('id', $product->id)->update([
                    'volume_amount' => 1000,
                    'volume_unit' => 'gram',
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Inferred product sizes are preserved when this migration is rolled back.
    }
};
