<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->integer('reorder_point')->default(10)->change();
        });

        DB::table('products')->update(['reorder_point' => 10]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Existing product reorder points are now standardized and are retained on rollback.
    }
};
