<?php

declare(strict_types=1);

use App\Enums\ClaimRequestStatus;
use App\Models\ClaimRequest;
use App\Models\FoundReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('claim request statuses are cast to the enum and active claim checks work per found report', function () {
    $user = User::create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'secret123',
        'phone' => '+15551234567',
    ]);

    $foundReport = FoundReport::create([
        'user_id' => $user->id,
        'item_name' => 'Wallet',
        'item_description' => 'Black leather wallet',
    ]);

    $pending = ClaimRequest::create([
        'user_id' => $user->id,
        'found_report_id' => $foundReport->id,
        'claim_description' => 'I found it near the station.',
        'status' => ClaimRequestStatus::PENDING->value,
        'expires_at' => now()->addDays(5),
    ]);

    expect($pending->status)->toBeInstanceOf(ClaimRequestStatus::class)
        ->and($pending->status->value)->toBe('pending')
        ->and(ClaimRequest::hasActiveClaimForFoundReport($foundReport->id))->toBeFalse();

    $active = ClaimRequest::create([
        'user_id' => $user->id,
        'found_report_id' => $foundReport->id,
        'claim_description' => 'This is my wallet.',
        'status' => ClaimRequestStatus::ACTIVE->value,
        'expires_at' => now()->addDays(2),
    ]);

    expect($active->status->value)->toBe('active')
        ->and(ClaimRequest::hasActiveClaimForFoundReport($foundReport->id))->toBeTrue()
        ->and(ClaimRequest::hasActiveClaimForFoundReport($foundReport->id, $active->id))->toBeFalse();
});
