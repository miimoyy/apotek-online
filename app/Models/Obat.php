<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obat';

    protected $fillable = [
        'nama_obat', 'idjenis', 'harga_jual',
        'deskripsi_obat', 'foto1', 'foto2', 'foto3', 'stok',
    ];

    public function jenisObat()
    {
        return $this->belongsTo(JenisObat::class, 'idjenis');
    }

    public function detailPembelian()
    {
        return $this->hasMany(DetailPembelian::class, 'id_obat');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_obat');
    }

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class, 'id_obat');
    }

    public function getFotoUtamaAttribute()
    {
        return $this->foto1 ?: 'images/no-image.png';
    }

    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga_jual, 0, ',', '.');
    }

    public function isStokRendah()
    {
        return $this->stok <= 10;
    }
}
