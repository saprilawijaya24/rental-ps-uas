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
    Schema::create('rentals', function (Blueprint $table) {
        $table->id();
        // Relasi ke tabel playstations
        $table->foreignId('playstation_id')->constrained('playstations');
        $table->string('nama_pelanggan');
        $table->dateTime('waktu_mulai');
        $table->dateTime('waktu_selesai')->nullable();
        $table->integer('durasi_jam')->nullable();
        $table->decimal('total_bayar', 12, 2)->nullable();
        $table->enum('status_pembayaran', ['pending', 'lunas'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
