<?php

namespace Database\Factories;

use App\Models\BorrowItem;
use App\Models\Instrument;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BorrowItem>
 */
class BorrowItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'inst_id' => Instrument::factory(),
            'user_id' => User::factory(),
        ];
    }
}
