<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Ubah kolom grand_total agar bisa null atau memiliki default value
            $table->decimal('grand_total', 12, 2)->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('grand_total', 12, 2)->nullable(false)->change();
        });
    }
};