<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_metode_bayar')->constrained('metode_bayar')->onDelete('cascade');
            $table->date('tgl_penjualan');
            $table->string('url_resep')->nullable();
            $table->decimal('ongkos_kirim', 12, 2)->default(0);
            $table->decimal('biaya_app', 12, 2)->default(0);
            $table->decimal('total_bayar', 15, 2)->default(0);
            $table->enum('status_order', [
                'Menunggu Konfirmasi',
                'Diproses',
                'Menunggu Kurir',
                'Dibatalkan Pembeli',
                'Dibatalkan Penjual',
                'Bermasalah',
                'Selesai'
            ])->default('Menunggu Konfirmasi');
            $table->text('keterangan_status')->nullable();
            $table->foreignId('id_jenis_kirim')->constrained('jenis_pengiriman')->onDelete('cascade');
            $table->foreignId('id_pelanggan')->constrained('pelanggan')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
