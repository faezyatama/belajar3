<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->integer('userId');
            $table->date('expired_date')->nullable();
            $table->string('nama', 255)->nullable();
            $table->string('alamat', 255)->nullable();
            $table->string('provinsi', 120)->nullable();
            $table->string('kabupaten', 120)->nullable();
            $table->string('kecamatan', 120)->nullable();
            $table->string('phone_number', 20)->nullable();

            $table->integer('jumlahUser')->default(2);
            $table->integer('modulSipi')->default(0);
            $table->integer('modulAplikasi')->default(0);
            $table->integer('modulApotek')->default(0);
            $table->integer('modulKlinik')->default(0);
            $table->integer('modulLelang')->default(0);
            $table->integer('modulHRM')->default(0);
            $table->integer('modulPOS')->default(0);
            $table->integer('modulGudang')->default(0);
            $table->integer('modulEcommerce')->default(0);

            $table->timestamps();
            $table->json('data')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
}
