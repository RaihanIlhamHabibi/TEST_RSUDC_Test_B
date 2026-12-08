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
        // Tabel pivot: relasi many-to-many antara tim dan pegawai.
        Schema::create('tim_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tim_id')->constrained('tim')->cascadeOnDelete();
            $table->foreignId('pegawai_id')->constrained('pegawai')->cascadeOnDelete();
            $table->enum('peran', ['Ketua', 'Anggota'])->default('Anggota');
            $table->timestamps();

            $table->unique(['tim_id', 'pegawai_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tim_pegawai');
    }
};
