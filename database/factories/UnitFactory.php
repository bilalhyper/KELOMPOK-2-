<?php

namespace Database\Factories;

use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

class UnitFactory extends Factory
{
    protected $model = Unit::class;

    public function definition(): array
    {
        $categories = ['Trail', 'Jeep'];
        $category = fake()->randomElement($categories);

        return [
            'name' => ($category === 'Trail' ? 'Trail ' : 'Jeep ') . fake()->words(2, true),
            'category' => $category,
            'price' => fake()->numberBetween(150000, 1500000),
            'price_weekday' => fake()->numberBetween(150000, 1200000),
            'price_weekend' => fake()->numberBetween(200000, 1500000),
            'status' => 'Ready',
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'cc' => $category === 'Trail' ? fake()->randomElement(['150', '250', '450']) : null,
            'passenger_capacity' => $category === 'Jeep' ? fake()->randomElement(['4', '5', '6']) : null,
            'fuel_type' => 'Bensin',
            'transmission' => 'Manual',
            'image_path' => $category === 'Trail' ? 'trail-unit.jpg' : 'jeep-unit.jpg',
            'features' => ['Feature 1', 'Feature 2', 'Feature 3'],
            'routes' => ['Route 1', 'Route 2'],
            'specifications' => [
                'Volume Silinder' => '150cc',
                'Sistem Pendingin' => 'Air Cooled',
            ],
        ];
    }
}
