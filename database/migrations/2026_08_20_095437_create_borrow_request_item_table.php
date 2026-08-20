<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('borrow_req_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrow_req_id')->constrained('borrow_req');
            $table->foreignId('inst_id')->constrained('instrument');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrow_req_item');
    }
};
