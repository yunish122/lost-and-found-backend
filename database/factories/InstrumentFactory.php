<?php

namespace Database\Factories;

use App\Models\Instrument;
use App\Models\InstrumentType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Instrument>
 */
class InstrumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'status' => fake()->randomElement(['available', 'borrowed', 'maintenance']),
            'instType_id' => InstrumentType::factory(),
        ];
    }
}
