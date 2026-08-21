<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['inst_id', 'user_id'])]
class BorrowItem extends Model
{
    use HasFactory;

    protected $table = 'borrow_item';

    public function instrument(): BelongsTo
    {
        return $this->belongsTo(Instrument::class, 'inst_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function instrumentRecord(): HasOne
    {
        return $this->hasOne(Instrument::class, 'id', 'inst_id');
    }
}
