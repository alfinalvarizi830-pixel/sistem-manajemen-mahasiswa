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
        Schema::create('khs', function (Blueprint $table) {
            $table->id();

            // Relasi ke mahasiswa
            $table->unsignedBigInteger('mahasiswa_id');

            // Data mata kuliah
            $table->string('kode_matkul');
            $table->string('mata_kuliah');

            // Jumlah SKS
            $table->integer('sks');

            // Nilai mahasiswa
            $table->string('nilai');

            // Mutu
            $table->integer('mutu');

            // Semester
            $table->integer('semester');

            $table->timestamps();

            // Foreign Key
            $table->foreign('mahasiswa_id')
                  ->references('id')
                  ->on('mahasiswa')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khs');
    }
};