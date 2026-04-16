<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            $table->string('bukti_bayar')->nullable()->after('url_resep');
            $table->timestamp('tgl_bayar')->nullable()->after('bukti_bayar');
        });
    }

    public function down(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            $table->dropColumn(['bukti_bayar', 'tgl_bayar']);
        });
    }
};
