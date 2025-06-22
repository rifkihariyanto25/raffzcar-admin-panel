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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('car_id')->constrained()->onDelete('cascade');

            $table->date('start_date');
            $table->date('end_date');
            $table->string('pickup_location');
            $table->string('return_location');

            // ✅ Tambahan field dari BookingController dan ERD
            $table->string('nama_lengkap');
            $table->string('whatsapp');
            $table->string('email');
            $table->enum('driver_option', ['yes', 'no'])->default('no');
            $table->string('ktp_image')->nullable();
            $table->string('sim_image')->nullable();
            $table->bigInteger('total_price')->default(0);
            $table->text('special_notes')->nullable();

            $table->enum('status', ['pending', 'confirmed', 'paid', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
