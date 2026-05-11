<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Tabel utama jadwal
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('ketua_hari_id')->constrained('siswas')->onDelete('cascade');
            $table->timestamps();
        });

        // Pivot: relasi banyak siswa di dalam jadwal
        Schema::create('jadwal_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->constrained('jadwals')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('jadwal_siswa');
        Schema::dropIfExists('jadwals');
    }
};
