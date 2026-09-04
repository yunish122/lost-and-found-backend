<?php

namespace App\Models;

use App\Enums\ClaimRequestStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClaimRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'found_report_id',
        'claim_description',
        'status',
        'expires_at',
    ];

    protected $casts = [
        'status' => ClaimRequestStatus::class,
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function foundReport(): BelongsTo
    {
        return $this->belongsTo(FoundReport::class);
    }

    public static function hasActiveClaimForFoundReport(int $foundReportId, ?int $excludeId = null): bool
    {
        $query = static::query()
            ->where('found_report_id', $foundReportId)
            ->where('status', ClaimRequestStatus::ACTIVE->value);

        if ($excludeId !== null) {
            $query->whereKeyNot($excludeId);
        }

        return $query->exists();
    }
}
