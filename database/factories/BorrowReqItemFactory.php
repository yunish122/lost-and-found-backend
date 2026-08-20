<?php

namespace Database\Factories;

use App\Models\BorrowReq;
use App\Models\BorrowReqItem;
use App\Models\Instrument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BorrowReqItem>
 */
class BorrowReqItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'borrow_req_id' => BorrowReq::factory(),
            'inst_id' => Instrument::factory(),
        ];
    }
}
