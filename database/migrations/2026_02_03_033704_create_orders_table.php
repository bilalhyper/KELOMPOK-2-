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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('unit_name');
            $table->string('category'); // Trail, Jeep, Paket Trip
            $table->decimal('total_price', 15, 2);
            $table->enum('status', ['Diproses', 'Selesai', 'Dibatalkan', 'Menunggu Pembayaran'])->default('Diproses');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('payment_method')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
