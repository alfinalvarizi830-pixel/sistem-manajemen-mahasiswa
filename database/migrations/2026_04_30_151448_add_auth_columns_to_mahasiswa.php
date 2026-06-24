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
        Schema::table('mahasiswa', function (Blueprint $table) {
            // Menambahkan kolom yang tadi menyebabkan error
            $table->string('email')->nullable()->after('alamat');
            $table->string('password')->nullable()->after('email');
            $table->string('role')->nullable()->after('password');
            // Menambahkan status agar fitur aktif/nonaktif bisa digunakan
            $table->string('status')->default('aktif')->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            // Menghapus kolom jika kita melakukan rollback
            $table->dropColumn(['email', 'password', 'role', 'status']);
        });
    }
};