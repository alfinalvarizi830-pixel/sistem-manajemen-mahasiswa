<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilais', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | RELASI MAHASISWA
            |--------------------------------------------------------------------------
            */
            $table->unsignedBigInteger('mahasiswa_id');

            /*
            |--------------------------------------------------------------------------
            | DATA MATA KULIAH
            |--------------------------------------------------------------------------
            */
            $table->string('kode_matkul');

            $table->string('mata_kuliah');

            $table->integer('sks');

            /*
            |--------------------------------------------------------------------------
            | NILAI
            |--------------------------------------------------------------------------
            */
            $table->enum('nilai', ['A', 'B', 'C', 'D', 'E']);

            /*
            |--------------------------------------------------------------------------
            | MUTU
            |--------------------------------------------------------------------------
            */
            $table->double('mutu')->default(0);

            /*
            |--------------------------------------------------------------------------
            | SEMESTER
            |--------------------------------------------------------------------------
            */
            $table->integer('semester')->default(1);

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | FOREIGN KEY
            |--------------------------------------------------------------------------
            */
            $table->foreign('mahasiswa_id')
                ->references('id')
                ->on('mahasiswa')
                ->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};