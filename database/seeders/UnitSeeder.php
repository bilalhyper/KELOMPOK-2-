<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            [
                'name' => 'CRF 150L',
                'category' => 'Trail',
                'price' => 150000,
                'status' => 'Ready',
                'description' => 'Motor trail handal untuk medan berat.',
                'image_path' => 'trail-unit.jpg',
                'specifications' => [
                    'Volume Silinder' => '150cc',
                    'Sistem Pendingin' => 'Air Cooled',
                    'Kapasitas Tangki' => '7.2L',
                ],
            ],
            [
                'name' => 'YAMAHA WR 155 R',
                'category' => 'Trail',
                'price' => 230000,
                'status' => 'Ready',
                'description' => 'Performa mesin tangguh dengan suspensi stabil.',
                'image_path' => 'trail-unit.jpg',
                'specifications' => [
                    'Volume Silinder' => '155cc',
                    'Sistem Pendingin' => 'Liquid Cooled',
                    'Kapasitas Tangki' => '8.1L',
                ],
            ],
            [
                'name' => 'JEEP WRANGLER RUBICON',
                'category' => 'Jeep',
                'price' => 1200000,
                'status' => 'Ready',
                'description' => 'Mobil offroad premium untuk petualangan maksimal.',
                'image_path' => 'jeep-unit.jpg',
                'specifications' => [
                    'Kapasitas Mesin' => '2000cc Turbo',
                    'Sistem Penggerak' => '4x4',
                    'Kapasitas Penumpang' => '4-5 Orang',
                ],
            ],
        ];

        foreach ($units as $unit) {
            Unit::updateOrCreate(['name' => $unit['name']], $unit);
        }

        // Add 10 more random units using factory
        Unit::factory(10)->create();
    }
}
