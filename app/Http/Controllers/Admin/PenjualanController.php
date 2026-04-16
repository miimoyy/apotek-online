<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penjualan::with('pelanggan', 'metodeBayar', 'jenisPengiriman');

        if ($request->status) {
            $query->where('status_order', $request->status);
        }

        $penjualan = $query->latest()->paginate(15);

        return view('admin.penjualan.index', compact('penjualan'));
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load('pelanggan', 'metodeBayar', 'jenisPengiriman', 'detailPenjualan.obat', 'pengiriman');
        return view('admin.penjualan.show', compact('penjualan'));
    }

    public function updateStatus(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'status_order' => 'required|in:Menunggu Konfirmasi,Diproses,Menunggu Kurir,Dibatalkan Pembeli,Dibatalkan Penjual,Bermasalah,Selesai',
            'keterangan_status' => 'nullable|string',
        ]);

        $penjualan->update([
            'status_order' => $request->status_order,
            'keterangan_status' => $request->keterangan_status,
        ]);

        return redirect()->back()->with('success', 'Status order berhasil diupdate.');
    }
}
