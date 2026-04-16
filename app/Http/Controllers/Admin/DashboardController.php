<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Pembelian;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalObat = Obat::count();
        $totalPelanggan = Pelanggan::count();
        $totalPenjualan = Penjualan::count();
        $pendapatanBulanIni = Penjualan::where('status_order', 'Selesai')
            ->whereBetween('tgl_penjualan', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('total_bayar');

        $pesananBaru = Penjualan::where('status_order', 'Menunggu Konfirmasi')
            ->with('pelanggan')
            ->latest()
            ->take(5)
            ->get();

        $stokMenipis = Obat::where('stok', '<=', 10)
            ->with('jenisObat')
            ->orderBy('stok', 'asc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalObat', 'totalPelanggan', 'totalPenjualan',
            'pendapatanBulanIni', 'pesananBaru', 'stokMenipis'
        ));
    }
}
