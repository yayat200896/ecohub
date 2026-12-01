<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->string('nama');
            $table->string('hp');
            $table->string('email')->nullable();
            $table->text('alamat');
            $table->string('produk');
            $table->integer('qty')->default(1);
            $table->bigInteger('total');
            $table->string('bayar');
            $table->string('kurir');
            $table->text('catatan')->nullable();
            $table->string('resi')->default('-');
            $table->string('status')->default('Menunggu');
            $table->string('jenis')->default('barang');
            $table->string('platform');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};