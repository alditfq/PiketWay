<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->text('catatan')->nullable();

            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('ketua_hari_id')->nullable();

            $table->foreign('user_id')->references('id')->on('siswas')->onDelete('cascade');
            $table->foreign('ketua_hari_id')->references('id')->on('siswas')->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
