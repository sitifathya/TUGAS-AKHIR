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
        Schema::table('bookings', function (Blueprint $table) {
            $table->text('address')->nullable()->after('status');
            $table->string('phone_number')->nullable()->after('address');
            $table->string('district')->nullable()->after('phone_number');
            $table->decimal('shipping_cost', 10, 2)->default(0)->after('district');
            $table->decimal('total_price', 10, 2)->default(0)->after('shipping_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['address', 'phone_number', 'district', 'shipping_cost', 'total_price']);
        });
    }
};
