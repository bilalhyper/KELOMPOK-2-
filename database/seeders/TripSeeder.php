<?php

namespace Database\Seeders;

use App\Models\Trip;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        $trips = [
            [
                'name' => 'Tour Bromo Sunrise',
                'destination' => 'Gunung Bromo',
                'price' => 500000,
                'status' => 'Aktif',
                'description' => 'Nikmati keindahan sunrise terbaik di dunia dari Puncak Penanjakan Bromo.',
                'banner_path' => 'paket-trip.jpg',
                'specifications' => [
                    'Durasi' => '12 Jam',
                    'Min. Peserta' => '5 Orang',
                    'Fasilitas' => 'Jeep 4x4, Tiket Masuk, Snack',
                ],
            ],
            [
                'name' => 'Kawah Ijen Blue Fire',
                'destination' => 'Ijen',
                'price' => 650000,
                'status' => 'Aktif',
                'description' => 'Melihat fenomena api biru yang langka di dunia.',
                'banner_path' => 'paket-trip.jpg',
                'specifications' => [
                    'Durasi' => '15 Jam',
                    'Titik Kumpul' => 'Malang/Batu',
                    'Fasilitas' => 'Guide, Masker Gas, Transportasi',
                ],
            ],
        ];

        foreach ($trips as $trip) {
            Trip::updateOrCreate(['name' => $trip['name']], $trip);
        }

        // Add 5 more random trips using factory
        Trip::factory(5)->create();
    }
}
