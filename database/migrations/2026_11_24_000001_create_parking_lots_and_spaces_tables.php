<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_lots', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('address', 255);
            $table->unsignedInteger('hourly_rate_cents');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('is_active');
        });

        Schema::create('parking_spaces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parking_lot_id')->constrained()->cascadeOnDelete();
            $table->string('label', 24);
            $table->string('vehicle_type')->default('standard');
            $table->string('status')->default('active');
            $table->timestamps();
            $table->unique(['parking_lot_id', 'label']);
            $table->index(['parking_lot_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_spaces');
        Schema::dropIfExists('parking_lots');
    }
};
