<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('shipping_courier')->nullable()->after('total_price');
            $table->string('shipping_service')->nullable()->after('shipping_courier');
            $table->decimal('shipping_cost', 10, 2)->default(0)->after('shipping_service');
            $table->decimal('grand_total', 12, 2)->default(0)->after('shipping_cost'); // default 0
            $table->string('shipping_zone')->nullable()->after('grand_total');
            $table->string('shipping_estimation')->nullable()->after('shipping_zone');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['shipping_courier', 'shipping_service', 'shipping_cost', 'grand_total', 'shipping_zone', 'shipping_estimation']);
        });
    }
};