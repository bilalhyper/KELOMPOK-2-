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
        // Ensure we have users, units, and trips first
        if (User::count() == 0) User::factory(5)->create();
        if (Unit::count() == 0) Unit::factory(10)->create();
        if (Trip::count() == 0) Trip::factory(5)->create();

        // Create 20 random orders using factory
        Order::factory(20)->create();
    }
}
