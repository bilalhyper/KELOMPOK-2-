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
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('unit_id')->nullable()->after('user_id')->constrained()->onDelete('set null');
            $table->foreignId('trip_id')->nullable()->after('unit_id')->constrained('trips')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('trip_id');
            $table->dropConstrainedForeignId('unit_id');
        });
    }
};
