<?php

namespace Database\Seeders;

use App\Models\Field;
use Illuminate\Database\Seeder;

class FieldSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lapangan Pagi — Sesi 08:00 - 18:00
        $pagi = Field::create([
            'name' => 'Lapangan Pagi',
            'type' => 'indoor',
            'description' => 'Sesi pagi hingga sore. Lapangan indoor dengan rumput sintetis berkualitas tinggi, pencahayaan alami dan LED.',
            'open_time' => '08:00',
            'close_time' => '18:00',
            'status' => 'active',
        ]);

        $pagi->prices()->createMany([
            ['day_type' => 'weekday', 'price_per_hour' => 80000],
            ['day_type' => 'weekend', 'price_per_hour' => 100000],
        ]);

        // Lapangan Malam — Sesi 18:00 - 23:00
        $malam = Field::create([
            'name' => 'Lapangan Malam',
            'type' => 'indoor',
            'description' => 'Sesi malam hari. Lapangan indoor dengan pencahayaan lampu sorot terang, suasana bermain malam yang nyaman.',
            'open_time' => '18:00',
            'close_time' => '23:00',
            'status' => 'active',
        ]);

        $malam->prices()->createMany([
            ['day_type' => 'weekday', 'price_per_hour' => 100000],
            ['day_type' => 'weekend', 'price_per_hour' => 120000],
        ]);
    }
}
