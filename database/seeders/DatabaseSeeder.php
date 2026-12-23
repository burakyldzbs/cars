<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Car;
use App\Models\Auction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password123'),
            ]
        );

        $bmw = Car::firstOrCreate(
            ['brand' => 'BMW', 'model' => '320i', 'year' => 2022],
            ['description' => 'Demo BMW auction vehicle']
        );

        $mercedes = Car::firstOrCreate(
            ['brand' => 'Mercedes-Benz', 'model' => 'C200', 'year' => 2023],
            ['description' => 'Demo Mercedes auction vehicle']
        );

        Auction::firstOrCreate(
            ['car_id' => $bmw->id],
            [
                'starting_price' => 1000000,
                'current_price' => 1000000,
                'starts_at' => now()->subHour(),
                'ends_at' => now()->addDays(3),
                'status' => 'active',
            ]
        );

        Auction::firstOrCreate(
            ['car_id' => $mercedes->id],
            [
                'starting_price' => 1500000,
                'current_price' => 1500000,
                'starts_at' => now()->subHour(),
                'ends_at' => now()->addDays(5),
                'status' => 'active',
            ]
        );
    }
}
