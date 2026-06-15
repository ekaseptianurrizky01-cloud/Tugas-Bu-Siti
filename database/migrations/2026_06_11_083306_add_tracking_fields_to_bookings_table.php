<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('tracking_number')->nullable()->after('payment_proof');
            $table->string('courier')->nullable()->after('tracking_number');
            $table->enum('delivery_status', [
                'pending', 
                'processing', 
                'packing', 
                'shipping', 
                'delivered', 
                'cancelled'
            ])->default('pending')->after('courier');
            $table->text('delivery_note')->nullable()->after('delivery_status');
            $table->date('estimated_delivery')->nullable()->after('delivery_note');
            $table->date('shipped_date')->nullable()->after('estimated_delivery');
            $table->date('delivered_date')->nullable()->after('shipped_date');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'tracking_number', 
                'courier', 
                'delivery_status', 
                'delivery_note',
                'estimated_delivery',
                'shipped_date',
                'delivered_date'
            ]);
        });
    }
};