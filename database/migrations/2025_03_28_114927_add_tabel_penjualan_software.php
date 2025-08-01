<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {

            $table->id()->autoIncrement();
            $table->string('kode', 22);
            $table->date('tanggal');
            $table->integer('userId');
            $table->integer('harga_total');
            $table->integer('diskon_total');
            $table->integer('penjualan_total');
            $table->string('metodeBayar');
            $table->string('buktiTransfer');
            $table->enum('status', ["request", "cek", "success", "failed"]);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
