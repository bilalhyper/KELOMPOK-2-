<?php

namespace Database\Factories;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;

class TripFactory extends Factory
{
    protected $model = Trip::class;

    public function definition(): array
    {
        return [
            'name' => 'Tour ' . fake()->city(),
            'category' => 'Paket Trip',
            'destination' => fake()->city(),
            'price' => fake()->numberBetween(350000, 1000000),
            'price_weekend' => fake()->numberBetween(450000, 1200000),
            'price_weekday' => fake()->numberBetween(350000, 1000000),
            'status' => 'Aktif',
            'description' => fake()->paragraph(),
            'banner_path' => 'paket-trip.jpg',
            'includes' => ['Guide', 'Transport', 'Snack'],
            'routes' => ['Point A', 'Point B', 'Point C'],
        ];
    }
}
