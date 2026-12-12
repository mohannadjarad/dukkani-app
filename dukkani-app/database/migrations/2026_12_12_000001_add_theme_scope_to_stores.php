<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->boolean('theme_on_storefront')->default(true)->after('theme_color');
            $table->boolean('theme_on_dashboard')->default(true)->after('theme_on_storefront');
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['theme_on_storefront', 'theme_on_dashboard']);
        });
    }
};