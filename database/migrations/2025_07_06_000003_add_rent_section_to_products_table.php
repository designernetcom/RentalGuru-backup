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
            $table->boolean('is_rentable')->default(false)->after('seo_description');
            $table->double('rental_price')->nullable()->after('is_rentable');
            $table->enum('rental_duration_type', ['1_month', '3_months', '6_months', '12_months'])->nullable()->after('rental_price');
            $table->integer('min_rental_duration')->nullable()->after('rental_duration_type');
            $table->integer('max_rental_duration')->nullable()->after('min_rental_duration');
            $table->text('rental_terms')->nullable()->after('max_rental_duration');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'is_rentable',
                'rental_price',
                'rental_duration_type',
                'min_rental_duration',
                'max_rental_duration',
                'rental_terms'
            ]);
        });
    }
};