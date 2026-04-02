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
        Schema::create('booking_details', function (Blueprint $table){
            $table->id('booking_detail_id');
            $table->foreignId('booking_id')->constrained('bookings', 'booking_id')->cascadeOnDelete();
            $table->foreignId('cottage_id')->constrained('cottages', 'cottage_id')->cascadeOnDelete();
            $table->date('booking_date');
            $table->date('visit_date');
            $table->string('status');
            $table->decimal('total_amount', 10, 2);
            $table->integer('pax');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};
