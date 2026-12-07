<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Snapshot the product's cost price on each sale line so gross profit
     * stays correct even if the product's cost changes later (or the
     * product leaves the catalog, e.g. Banana Cue).
     */
    public function up(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->integer('cost_price')->nullable()->after('unit_price');
        });
    }

    public function down(): void
    {
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });
    }
};
