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
        Schema::create('produks', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->string('namaProduk');
            $table->string('keterangan');
            $table->enum('kategori', ['software', 'pelatihan']);
            $table->integer('quantity')->default(0);
            $table->enum('satuan', ['jam', 'pax', 'bulan', 'hari']);

            $table->integer('hargaUmum')->default(0);
            $table->integer('hargaPrivate')->default(0);
            $table->integer('diskon')->default(0);
            $table->string('images');

            $table->timestamps();        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');

    }
};
