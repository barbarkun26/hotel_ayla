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
            $table->string('deposit_type')->nullable(); // identity_card, money, none
            $table->decimal('deposit_amount', 10, 2)->default(0.00);
            $table->string('deposit_status')->default('none'); // held, returned, none
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['deposit_type', 'deposit_amount', 'deposit_status']);
        });
    }
};
