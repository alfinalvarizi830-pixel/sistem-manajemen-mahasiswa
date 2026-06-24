<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nilais', function (Blueprint $table) {

            $table->string('kode_matkul')
                ->after('mahasiswa_id');

            $table->double('mutu')
                ->default(0)
                ->after('nilai');

            $table->integer('semester')
                ->default(1)
                ->after('mutu');

        });
    }

    public function down(): void
    {
        Schema::table('nilais', function (Blueprint $table) {

            $table->dropColumn([

                'kode_matkul',
                'mutu',
                'semester'

            ]);

        });
    }
};