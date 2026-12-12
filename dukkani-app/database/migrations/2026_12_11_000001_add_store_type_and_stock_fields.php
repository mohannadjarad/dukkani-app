<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            // Existing stores are bakeries/made-to-order stores, so the default
            // keeps their behaviour exactly as it was before this migration.
            $table->string('store_type', 20)->default('food');
            $table->string('order_mode', 20)->default('scheduled');
        });

        Schema::table('products', function (Blueprint $table) {
            // Stock is opt-in: food stores keep selling made-to-order items
            // without a quantity, while ready-to-ship stores can cap it.
            $table->boolean('track_stock')->default(false);
            $table->integer('stock_quantity')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['track_stock', 'stock_quantity']);
        });

        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['store_type', 'order_mode']);
        });
    }
};
