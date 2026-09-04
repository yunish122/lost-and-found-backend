<?php

use App\Enums\ClaimRequestStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claim_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('found_report_id')->constrained()->restrictOnDelete();
            $table->text('claim_description');
            $table->enum('status', array_map(fn ($case) => $case->value, ClaimRequestStatus::cases()));
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->index(['found_report_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claim_requests');
    }
};
