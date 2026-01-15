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
            $table->enum('payment_type', ['full', 'dp'])->default('full')->after('total_price');
            $table->decimal('remaining_payment', 10, 2)->default(0)->after('payment_type');
            $table->json('additional_services')->nullable()->after('remaining_payment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['payment_type', 'remaining_payment', 'additional_services']);
        });
    }
};
