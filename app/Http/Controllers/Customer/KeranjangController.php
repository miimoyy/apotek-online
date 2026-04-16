<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Obat;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\MetodeBayar;
use App\Models\JenisPengiriman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    public function index()
    {
        $pelangganId = session('pelanggan_id');
        $keranjang = Keranjang::with('obat.jenisObat')
            ->where('id_pelanggan', $pelangganId)
            ->get();
        $total = $keranjang->sum('subtotal');

        return view('customer.keranjang', compact('keranjang', 'total'));
    }

    public function tambah(Request $request)
    {
        $request->validate([
            'id_obat' => 'required|exists:obat,id',
            'jumlah' => 'nullable|integer|min:1',
        ]);

        $pelangganId = session('pelanggan_id');
        $obat = Obat::findOrFail($request->id_obat);
        $jumlah = $request->jumlah ?? 1;

        $existing = Keranjang::where('id_pelanggan', $pelangganId)
            ->where('id_obat', $obat->id)
            ->first();

        if ($existing) {
            $existing->update([
                'jumlah_order' => $existing->jumlah_order + $jumlah,
                'subtotal' => ($existing->jumlah_order + $jumlah) * $obat->harga_jual,
            ]);
        } else {
            Keranjang::create([
                'id_pelanggan' => $pelangganId,
                'id_obat' => $obat->id,
                'jumlah_order' => $jumlah,
                'harga' => $obat->harga_jual,
                'subtotal' => $jumlah * $obat->harga_jual,
            ]);
        }

        return redirect()->back()->with('success', 'Obat ditambahkan ke keranjang.');
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        $request->validate(['jumlah' => 'required|integer|min:1']);

        $keranjang->update([
            'jumlah_order' => $request->jumlah,
            'subtotal' => $request->jumlah * $keranjang->harga,
        ]);

        return redirect()->back()->with('success', 'Keranjang diupdate.');
    }

    public function hapus(Keranjang $keranjang)
    {
        $keranjang->delete();
        return redirect()->back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout()
    {
        $pelangganId = session('pelanggan_id');
        $pelanggan = Pelanggan::findOrFail($pelangganId);
        $keranjang = Keranjang::with('obat')
            ->where('id_pelanggan', $pelangganId)
            ->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('customer.keranjang')->with('error', 'Keranjang kosong.');
        }

        $total = $keranjang->sum('subtotal');
        $metodeBayar = MetodeBayar::all();
        $jenisPengiriman = JenisPengiriman::all();

        return view('customer.checkout', compact('pelanggan', 'keranjang', 'total', 'metodeBayar', 'jenisPengiriman'));
    }

    public function prosesCheckout(Request $request)
    {
        $request->validate([
            'id_metode_bayar' => 'required|exists:metode_bayar,id',
            'id_jenis_kirim' => 'required|exists:jenis_pengiriman,id',
            'alamat_index' => 'required|in:1,2,3',
            'url_resep' => 'nullable|image|max:2048',
        ]);

        $pelangganId = session('pelanggan_id');
        $keranjang = Keranjang::with('obat')
            ->where('id_pelanggan', $pelangganId)
            ->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('customer.keranjang')->with('error', 'Keranjang kosong.');
        }

        DB::transaction(function () use ($request, $keranjang, $pelangganId) {
            $totalBarang = $keranjang->sum('subtotal');
            $ongkosKirim = 15000;
            $biayaApp = 2000;
            $totalBayar = $totalBarang + $ongkosKirim + $biayaApp;

            $urlResep = null;
            if ($request->hasFile('url_resep')) {
                $urlResep = $request->file('url_resep')->store('resep', 'public');
            }

            $penjualan = Penjualan::create([
                'id_metode_bayar' => $request->id_metode_bayar,
                'tgl_penjualan' => now(),
                'url_resep' => $urlResep,
                'ongkos_kirim' => $ongkosKirim,
                'biaya_app' => $biayaApp,
                'total_bayar' => $totalBayar,
                'status_order' => 'Menunggu Konfirmasi',
                'id_jenis_kirim' => $request->id_jenis_kirim,
                'id_pelanggan' => $pelangganId,
            ]);

            foreach ($keranjang as $item) {
                DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id,
                    'id_obat' => $item->id_obat,
                    'jumlah_beli' => $item->jumlah_order,
                    'harga_beli' => $item->harga,
                    'subtotal' => $item->subtotal,
                ]);

                // Kurangi stok
                $item->obat->decrement('stok', $item->jumlah_order);
            }

            // Kosongkan keranjang
            Keranjang::where('id_pelanggan', $pelangganId)->delete();
        });

        return redirect()->route('customer.pesanan')->with('success', 'Pesanan berhasil dibuat!');
    }
}
