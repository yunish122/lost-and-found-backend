<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code'])]
class InstrumentType extends Model
{
    use HasFactory;

    protected $table = 'instrument_type';

    public function instruments(): HasMany
    {
        return $this->hasMany(Instrument::class, 'instType_id');
    }
}
