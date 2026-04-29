<?php

namespace Database\Factories;

use App\Models\Field;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Field>
 */
class FieldFactory extends Factory
{
    protected $model = Field::class;

    public function definition(): array
    {
        return [
            'name'       => 'Lapangan ' . fake()->randomLetter(),
            'type'       => fake()->randomElement(['indoor', 'outdoor']),
            'description'=> fake()->sentence(),
            'open_time'  => '08:00',
            'close_time' => '24:00',
            'status'     => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}
