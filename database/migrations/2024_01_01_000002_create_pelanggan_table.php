<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan');
            $table->string('email')->unique();
            $table->string('katakunci');
            $table->string('no_telp')->nullable();
            $table->string('alamat1')->nullable();
            $table->string('alamat2')->nullable();
            $table->string('alamat3')->nullable();
            $table->string('kota1')->nullable();
            $table->string('kota2')->nullable();
            $table->string('kota3')->nullable();
            $table->string('propinsi1')->nullable();
            $table->string('propinsi2')->nullable();
            $table->string('propinsi3')->nullable();
            $table->string('kodepos1')->nullable();
            $table->string('kodepos2')->nullable();
            $table->string('kodepos3')->nullable();
            $table->string('foto')->nullable();
            $table->string('url_ktp')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
