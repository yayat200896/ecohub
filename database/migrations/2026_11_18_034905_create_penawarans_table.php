<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penawarans', function (Blueprint $table) {
            $table->id();
            $table->string('penawaran_id')->unique();
            $table->string('nama_perusahaan');
            $table->string('email');
            $table->string('hp');
            $table->string('estimasi')->nullable();
            $table->text('pesan')->nullable();
            $table->string('platform');
            $table->string('status')->default('Menunggu - Penawaran Baru');
            $table->boolean('sudah_dibaca')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penawarans');
    }
};