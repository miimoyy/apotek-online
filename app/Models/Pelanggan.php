<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pelanggan extends Authenticatable
{
    use HasFactory;

    protected $table = 'pelanggan';
    protected $guard = 'pelanggan';

    protected $fillable = [
        'nama_pelanggan', 'email', 'katakunci', 'no_telp',
        'alamat1', 'alamat2', 'alamat3',
        'kota1', 'kota2', 'kota3',
        'propinsi1', 'propinsi2', 'propinsi3',
        'kodepos1', 'kodepos2', 'kodepos3',
        'foto', 'url_ktp',
    ];

    protected $hidden = [
        'katakunci',
    ];

    public function getAuthPassword()
    {
        return $this->katakunci;
    }

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class, 'id_pelanggan');
    }

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_pelanggan');
    }

    public function getAlamatAttribute()
    {
        $addresses = [];
        for ($i = 1; $i <= 3; $i++) {
            $alamat = $this->{"alamat{$i}"};
            if ($alamat) {
                $addresses[] = [
                    'index' => $i,
                    'alamat' => $alamat,
                    'kota' => $this->{"kota{$i}"},
                    'propinsi' => $this->{"propinsi{$i}"},
                    'kodepos' => $this->{"kodepos{$i}"},
                ];
            }
        }
        return $addresses;
    }
}
