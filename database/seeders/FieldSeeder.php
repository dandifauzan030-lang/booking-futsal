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
        // Lapangan A — Indoor
        $fieldA = Field::create([
            'name' => 'Lapangan A',
            'type' => 'indoor',
            'description' => 'Lapangan indoor dengan rumput sintetis berkualitas tinggi, pencahayaan LED, dan ventilasi yang baik.',
            'open_time' => '08:00',
            'close_time' => '24:00',
            'status' => 'active',
        ]);

        $fieldA->prices()->createMany([
            ['day_type' => 'weekday', 'price_per_hour' => 80000],
            ['day_type' => 'weekend', 'price_per_hour' => 100000],
        ]);

        // Lapangan B — Outdoor
        $fieldB = Field::create([
            'name' => 'Lapangan B',
            'type' => 'outdoor',
            'description' => 'Lapangan outdoor dengan rumput sintetis, cocok untuk bermain di sore dan malam hari dengan lampu sorot.',
            'open_time' => '08:00',
            'close_time' => '24:00',
            'status' => 'active',
        ]);

        $fieldB->prices()->createMany([
            ['day_type' => 'weekday', 'price_per_hour' => 80000],
            ['day_type' => 'weekend', 'price_per_hour' => 100000],
        ]);
    }
}
