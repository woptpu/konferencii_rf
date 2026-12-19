<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Room::firstOrCreate(
            ['room_number' => '101'],
            [
                'type' => 'Стандарт',
                'capacity' => 2,
                'price_per_night' => 2500,
                'is_available' => true,
            ],
        );

        Room::firstOrCreate(
            ['room_number' => '102'],
            [
                'type' => 'Люкс',
                'capacity' => 3,
                'price_per_night' => 3900,
                'is_available' => true,
            ],
        );

        Room::firstOrCreate(
            ['room_number' => '103'],
            [
                'type' => 'Коворкинг',
                'capacity' => 12,
                'price_per_night' => 3500,
                'is_available' => true,
            ],
        );

        Room::firstOrCreate(
            ['room_number' => '104'],
            [
                'type' => 'Кинозал',
                'capacity' => 40,
                'price_per_night' => 7500,
                'is_available' => true,
            ],
        );
    }
}
