<?php

namespace Database\Factories;

use App\Models\BorrowReq;
use App\Models\Instrument;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BorrowReq>
 */
class BorrowReqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'inst_id' => Instrument::factory(),
        ];
    }
}
