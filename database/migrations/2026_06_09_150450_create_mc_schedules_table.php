<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mc_schedules', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->enum('status', ['available', 'booked', 'full'])->default('available');
            $table->integer('max_bookings')->default(5);
            $table->integer('current_bookings')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mc_schedules');
    }
};