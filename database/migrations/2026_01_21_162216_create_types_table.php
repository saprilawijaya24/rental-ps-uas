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
    Schema::create('types', function (Blueprint $table) {
        $table->id();
        $table->string('nama_jenis'); // Contoh: PS5, PS4 Pro
        $table->decimal('harga_per_jam', 10, 2); // Menggunakan decimal agar lebih presisi untuk uang
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('types');
    }
};
