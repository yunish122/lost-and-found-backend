<?php

namespace Database\Factories;

use App\Models\InstrumentType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InstrumentType>
 */
class InstrumentTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('IT-####')),
        ];
    }
}
