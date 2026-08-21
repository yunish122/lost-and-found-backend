<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_id', 'inst_id'])]
class BorrowReq extends Model
{
    use HasFactory;

    protected $table = 'borrow_req';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function instrument(): BelongsTo
    {
        return $this->belongsTo(Instrument::class, 'inst_id');
    }

    public function borrowReqItems(): HasMany
    {
        return $this->hasMany(BorrowReqItem::class, 'borrow_req_id');
    }

    public function instruments(): BelongsToMany
    {
        return $this->belongsToMany(Instrument::class, 'borrow_req_item', 'borrow_req_id', 'inst_id');
    }

    public function primaryInstrument(): HasOne
    {
        return $this->hasOne(Instrument::class, 'id', 'inst_id');
    }
}
