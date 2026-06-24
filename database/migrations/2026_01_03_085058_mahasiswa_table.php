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
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->string('nim')->unique();
            $table->string('nama');
            $table->unsignedBigInteger('prodi_id');
            $table->year('angkatan');
            $table->text('alamat')->nullable();
            $table->timestamps();

            // Aturan ini memastikan tidak ada data mahasiswa yang "yatim piatu"
            // jika prodi dihapus, maka mahasiswanya ikut terhapus.
            $table->foreign('prodi_id')
                  ->references('id')
                  ->on('prodi')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};