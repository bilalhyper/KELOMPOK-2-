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
        Schema::table('trips', function (Blueprint $table) {
            $table->decimal('price_weekend', 12, 2)->after('price')->nullable();
            $table->decimal('price_weekday', 12, 2)->after('price_weekend')->nullable();
            $table->json('includes')->nullable()->after('destination');
            $table->string('category')->default('paket-trip')->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn(['price_weekend', 'price_weekday', 'includes', 'category']);
        });
    }
};
