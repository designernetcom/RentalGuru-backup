<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('rent_price_1_month', 8, 2)->nullable()->after('price');
            $table->decimal('rent_price_6_months', 8, 2)->nullable()->after('rent_price_1_month');
            $table->decimal('rent_price_12_months', 8, 2)->nullable()->after('rent_price_6_months');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['rent_price_1_month', 'rent_price_6_months', 'rent_price_12_months']);
        });
    }
};
