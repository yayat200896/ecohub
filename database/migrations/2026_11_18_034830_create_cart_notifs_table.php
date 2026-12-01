<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_notifs', function (Blueprint $table) {
            $table->id();
            $table->string('notif_id')->unique();
            $table->string('produk');
            $table->bigInteger('harga');
            $table->integer('qty')->default(1);
            $table->string('gambar')->nullable();
            $table->string('platform');
            $table->string('status')->default('Baru Masuk Keranjang - Belum Checkout');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_notifs');
    }
};