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
        Schema::create('keranjangs', function (Blueprint $table) {

            $table->id()->autoIncrement();
            $table->integer('userId');
            $table->enum('kategori', ['software', 'pelatihan']);
            $table->integer('produkId');
            $table->integer('jumlah');
            $table->string('satuan',22);
            $table->integer('harga');
            $table->integer('diskon');
            $table->integer('total');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keranjangs');

    }
};
