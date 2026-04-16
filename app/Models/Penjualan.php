<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';

    protected $fillable = [
        'id_metode_bayar', 'tgl_penjualan', 'url_resep',
        'bukti_bayar', 'tgl_bayar',
        'ongkos_kirim', 'biaya_app', 'total_bayar',
        'status_order', 'keterangan_status',
        'id_jenis_kirim', 'id_pelanggan',
    ];

    protected $casts = [
        'tgl_penjualan' => 'date',
        'tgl_bayar' => 'datetime',
    ];

    public function getSudahBayarAttribute()
    {
        return !empty($this->bukti_bayar);
    }

    public function metodeBayar()
    {
        return $this->belongsTo(MetodeBayar::class, 'id_metode_bayar');
    }

    public function jenisPengiriman()
    {
        return $this->belongsTo(JenisPengiriman::class, 'id_jenis_kirim');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan');
    }

    public function pengiriman()
    {
        return $this->hasOne(Pengiriman::class, 'id_penjualan');
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status_order) {
            'Menunggu Konfirmasi' => 'warning',
            'Diproses' => 'info',
            'Menunggu Kurir' => 'info',
            'Selesai' => 'success',
            'Dibatalkan Pembeli', 'Dibatalkan Penjual' => 'danger',
            'Bermasalah' => 'danger',
            default => 'info',
        };
    }
}
