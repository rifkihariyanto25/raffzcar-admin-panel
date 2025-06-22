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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();

            $table->string('nama_mobil');             // sebelumnya 'name'
            $table->string('tipe_mobil');             // sebelumnya 'type'
            $table->integer('year');
            $table->bigInteger('harga_per_hari');     // sebelumnya 'price_per_day'
            $table->text('description')->nullable();

            $table->boolean('status')->default(true); // sebelumnya 'available'
            $table->string('foto_mobil')->nullable(); // baru
            $table->integer('jumlah_unit')->default(1); // baru

            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
