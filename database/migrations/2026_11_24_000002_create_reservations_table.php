<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parking_space_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('reference', 20)->unique();
            $table->text('qr_token');
            $table->char('qr_token_hash', 64)->unique();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->dateTime('checked_in_at')->nullable();
            $table->dateTime('checked_out_at')->nullable();
            $table->unsignedInteger('hourly_rate_cents');
            $table->unsignedInteger('estimated_total_cents');
            $table->unsignedInteger('total_cents')->nullable();
            $table->string('status')->default('reserved');
            $table->timestamps();
            $table->index(['parking_space_id', 'starts_at', 'ends_at']);
            $table->index(['user_id', 'starts_at']);
            $table->index(['status', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
