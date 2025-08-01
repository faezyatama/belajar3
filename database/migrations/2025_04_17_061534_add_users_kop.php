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
        Schema::create('users_kops', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->integer('userId');
            $table->enum('skema', ['Baru', 'Pengembangan', 'Revitalisasi', 'Ready'])->default('Baru');
            $table->enum('status', ['DRAFT', 'PROSES', 'SELESAI'])->default('DRAFT');
            $table->string('nama')->default('Koperasi Merah Putih ');
            $table->string('alamat')->default('Belum Diatur');
            $table->string('provinsi')->default('Belum Diatur');
            $table->string('kabupaten')->default('Belum Diatur');
            $table->string('kecamatan')->default('Belum Diatur');
            $table->string('kelurahan')->default('Belum Diatur');
            $table->string('file_musdes')->default('no-file.jpg');
            $table->string('file_rapat_anggota')->default('no-file.jpg');
            $table->integer('unitSipi')->default(0);
            $table->integer('unitGudang')->default(0);
            $table->integer('unitToko')->default(0);
            $table->integer('unitKlinik')->default(0);
            $table->integer('unitApotek')->default(0);
            $table->integer('unitTransportasi')->default(0);
            $table->string('unitLainnya')->default('');
            $table->integer('sudahAdaNotaris')->default(0);
            $table->string('namaKuasa')->default('');
            $table->string('emailKuasa')->default('');
            $table->string('hpKuasa')->default('');
            $table->string('fileKuasa')->default('no-file.jpg');
            $table->string('logo')->default('logokoperasi.png');
            $table->integer('step')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_kops');
    }
};
