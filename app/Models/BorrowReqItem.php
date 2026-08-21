<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['borrow_req_id', 'inst_id'])]
class BorrowReqItem extends Model
{
    use HasFactory;

    protected $table = 'borrow_req_item';

    public function borrowReq(): BelongsTo
    {
        return $this->belongsTo(BorrowReq::class, 'borrow_req_id');
    }

    public function instrument(): BelongsTo
    {
        return $this->belongsTo(Instrument::class, 'inst_id');
    }
}
