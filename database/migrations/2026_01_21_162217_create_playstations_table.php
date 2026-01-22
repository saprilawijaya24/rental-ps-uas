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
    Schema::create('playstations', function (Blueprint $table) {
        $table->id();
        // Relasi ke tabel types
        $table->foreignId('type_id')->constrained('types')->onDelete('cascade');
        $table->string('nama_unit'); // Contoh: PS5-01
        $table->string('nomor_seri')->unique();
        $table->enum('status', ['tersedia', 'disewa', 'perbaikan'])->default('tersedia');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('playstations');
    }
};
