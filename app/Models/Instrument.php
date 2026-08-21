<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['status', 'instType_id'])]
class Instrument extends Model
{
    use HasFactory;

    protected $table = 'instrument';

    public function instrumentType(): BelongsTo
    {
        return $this->belongsTo(InstrumentType::class, 'instType_id');
    }

    public function borrowItem(): HasOne
    {
        return $this->hasOne(BorrowItem::class, 'inst_id');
    }

    public function borrowReq(): HasOne
    {
        return $this->hasOne(BorrowReq::class, 'inst_id');
    }

    public function borrowReqs(): BelongsToMany
    {
        return $this->belongsToMany(BorrowReq::class, 'borrow_req_item', 'inst_id', 'borrow_req_id');
    }
}
