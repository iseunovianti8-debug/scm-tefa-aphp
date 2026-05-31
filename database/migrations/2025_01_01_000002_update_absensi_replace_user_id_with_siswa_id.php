<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            // Hapus kolom user_id lama
            $table->dropColumn('user_id');

            // Tambah siswa_id yang relasi ke tabel siswas
            $table->foreignId('siswa_id')
                ->after('id')
                ->constrained('siswas')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
            $table->dropColumn('siswa_id');
            $table->unsignedBigInteger('user_id')->after('id')->nullable();
        });
    }
};
