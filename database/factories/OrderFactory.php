<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use App\Models\Unit;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $isTrip = fake()->boolean();
        $user = User::inRandomOrder()->first() ?? User::factory()->create();
        
        $data = [
            'order_id' => 'TRN' . fake()->unique()->numberBetween(100000, 999999),
            'user_id' => $user->id,
            'total_price' => fake()->numberBetween(500000, 3000000),
            'status' => fake()->randomElement(['Diproses', 'Selesai', 'Dibatalkan', 'Menunggu Pembayaran']),
            'start_date' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween('+1 month', '+2 months')->format('Y-m-d'),
            'payment_method' => fake()->randomElement(['Bank Transfer', 'E-Wallet', 'Cash']),
        ];

        if ($isTrip) {
            $trip = Trip::inRandomOrder()->first() ?? Trip::factory()->create();
            $data['trip_id'] = $trip->id;
            $data['unit_name'] = $trip->name;
            $data['category'] = 'Paket Trip';
        } else {
            $unit = Unit::inRandomOrder()->first() ?? Unit::factory()->create();
            $data['unit_id'] = $unit->id;
            $data['unit_name'] = $unit->name;
            $data['category'] = $unit->category;
        }

        return $data;
    }
}
