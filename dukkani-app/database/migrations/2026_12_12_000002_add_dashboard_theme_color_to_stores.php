<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('stores', 'dashboard_theme_color')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->string('dashboard_theme_color', 7)->nullable()->after('theme_color');
            });
        }

        // The earlier scope toggles are replaced by two independent colours.
        if (Schema::hasColumn('stores', 'dashboard_theme_color')) {
            // Preserve the look sellers already had before the split.
            if (Schema::hasColumn('stores', 'theme_on_dashboard')) {
                DB::table('stores')
                    ->where('theme_on_dashboard', true)
                    ->whereNotNull('theme_color')
                    ->update(['dashboard_theme_color' => DB::raw('theme_color')]);
            }
        }

        // The earlier scope toggles are replaced by two independent colours.
        if (Schema::hasColumn('stores', 'theme_on_storefront')) {
            DB::table('stores')->where('theme_on_storefront', false)->update(['theme_color' => null]);

            Schema::table('stores', function (Blueprint $table) {
                $table->dropColumn(['theme_on_storefront', 'theme_on_dashboard']);
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('stores', 'theme_on_storefront')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->boolean('theme_on_storefront')->default(true)->after('dashboard_theme_color');
                $table->boolean('theme_on_dashboard')->default(true)->after('theme_on_storefront');
            });
        }

        if (Schema::hasColumn('stores', 'dashboard_theme_color')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->dropColumn('dashboard_theme_color');
            });
        }
    }
};