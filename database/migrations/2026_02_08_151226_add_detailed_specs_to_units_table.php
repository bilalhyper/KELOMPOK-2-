<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->string('cc')->nullable()->after('category');
            $table->string('fuel_type')->nullable()->after('cc'); // Bensin, Solar
            $table->string('transmission')->nullable()->after('fuel_type'); // Manual, Matic
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn(['cc', 'fuel_type', 'transmission']);
        });
    }
};
