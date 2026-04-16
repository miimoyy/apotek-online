<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembelian;
use App\Models\DetailPembelian;
use App\Models\Distributor;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelian = Pembelian::with('distributor', 'detailPembelian')
            ->latest()
            ->paginate(15);
        return view('admin.pembelian.index', compact('pembelian'));
    }

    public function create()
    {
        $distributor = Distributor::all();
        $obat = Obat::all();
        return view('admin.pembelian.create', compact('distributor', 'obat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nonota' => 'required|string|unique:pembelian,nonota',
            'tgl_pembelian' => 'required|date',
            'id_distributor' => 'required|exists:distributor,id',
            'items' => 'required|array|min:1',
            'items.*.id_obat' => 'required|exists:obat,id',
            'items.*.jumlah_beli' => 'required|integer|min:1',
            'items.*.harga_beli' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $totalBayar = 0;

            $pembelian = Pembelian::create([
                'nonota' => $request->nonota,
                'tgl_pembelian' => $request->tgl_pembelian,
                'id_distributor' => $request->id_distributor,
                'total_bayar' => 0,
            ]);

            foreach ($request->items as $item) {
                $subtotal = $item['jumlah_beli'] * $item['harga_beli'];
                $totalBayar += $subtotal;

                DetailPembelian::create([
                    'id_pembelian' => $pembelian->id,
                    'id_obat' => $item['id_obat'],
                    'jumlah_beli' => $item['jumlah_beli'],
                    'harga_beli' => $item['harga_beli'],
                    'subtotal' => $subtotal,
                ]);

                // Auto update stok obat
                $obat = Obat::find($item['id_obat']);
                $obat->increment('stok', $item['jumlah_beli']);
            }

            $pembelian->update(['total_bayar' => $totalBayar]);
        });

        return redirect()->route('admin.pembelian.index')->with('success', 'Pembelian berhasil dicatat dan stok terupdate.');
    }

    public function show(Pembelian $pembelian)
    {
        $pembelian->load('distributor', 'detailPembelian.obat');
        return view('admin.pembelian.show', compact('pembelian'));
    }

    public function destroy(Pembelian $pembelian)
    {
        DB::transaction(function () use ($pembelian) {
            foreach ($pembelian->detailPembelian as $detail) {
                $obat = Obat::find($detail->id_obat);
                $obat->decrement('stok', $detail->jumlah_beli);
            }
            $pembelian->delete();
        });

        return redirect()->route('admin.pembelian.index')->with('success', 'Pembelian berhasil dihapus.');
    }
}
