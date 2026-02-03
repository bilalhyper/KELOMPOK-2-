<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function up(): void
    {
        // This is a Seeder, it uses run() method usually, 
        // but Laravel's make:seeder creates a run() method.
    }

    public function run(): void
    {
        $user = User::first();
        if (!$user) return;

        Order::create([
            'order_id' => 'TRN1900419',
            'user_id' => $user->id,
            'unit_name' => 'CRF 150L',
            'category' => 'Trail',
            'total_price' => 1450000,
            'status' => 'Diproses',
            'start_date' => '2024-05-02',
            'end_date' => '2024-05-05',
            'payment_method' => 'Bank Transfer'
        ]);

        Order::create([
            'order_id' => 'TRN1900008',
            'user_id' => $user->id,
            'unit_name' => 'Jeep Bromo Sunrise',
            'category' => 'Jeep',
            'total_price' => 750000,
            'status' => 'Selesai',
            'start_date' => '2024-04-15',
            'end_date' => '2024-04-17',
            'payment_method' => 'E-Wallet'
        ]);
        
        Order::create([
            'order_id' => 'TRN1900123',
            'user_id' => $user->id,
            'unit_name' => 'Kawah Ijen Blue Fire',
            'category' => 'Paket Trip',
            'total_price' => 2500000,
            'status' => 'Menunggu Pembayaran',
            'start_date' => '2024-06-10',
            'end_date' => '2024-06-12',
            'payment_method' => 'Bank Transfer'
        ]);
    }
}
