<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::findOrFail(session('pelanggan_id'));
        return view('customer.profil', compact('pelanggan'));
    }

    public function update(Request $request)
    {
        $pelanggan = Pelanggan::findOrFail(session('pelanggan_id'));

        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_telp' => 'nullable|string|max:20',
            'alamat1' => 'nullable|string', 'kota1' => 'nullable|string',
            'propinsi1' => 'nullable|string', 'kodepos1' => 'nullable|string',
            'alamat2' => 'nullable|string', 'kota2' => 'nullable|string',
            'propinsi2' => 'nullable|string', 'kodepos2' => 'nullable|string',
            'alamat3' => 'nullable|string', 'kota3' => 'nullable|string',
            'propinsi3' => 'nullable|string', 'kodepos3' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
            'url_ktp' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($pelanggan->foto) {
                Storage::disk('public')->delete($pelanggan->foto);
            }
            $validated['foto'] = $request->file('foto')->store('pelanggan', 'public');
        }

        if ($request->hasFile('url_ktp')) {
            if ($pelanggan->url_ktp) {
                Storage::disk('public')->delete($pelanggan->url_ktp);
            }
            $validated['url_ktp'] = $request->file('url_ktp')->store('ktp', 'public');
        }

        $pelanggan->update($validated);
        session(['pelanggan_nama' => $validated['nama_pelanggan']]);

        return redirect()->back()->with('success', 'Profil berhasil diupdate.');
    }

    public function pesanan()
    {
        $penjualan = Penjualan::with('detailPenjualan.obat', 'metodeBayar', 'jenisPengiriman', 'pengiriman')
            ->where('id_pelanggan', session('pelanggan_id'))
            ->latest()
            ->paginate(10);

        return view('customer.pesanan', compact('penjualan'));
    }

    public function detailPesanan(Penjualan $penjualan)
    {
        if ($penjualan->id_pelanggan !== session('pelanggan_id')) {
            abort(403);
        }

        $penjualan->load('detailPenjualan.obat', 'metodeBayar', 'jenisPengiriman', 'pengiriman');

        return view('customer.detail-pesanan', compact('penjualan'));
    }

    public function uploadBuktiBayar(Request $request, Penjualan $penjualan)
    {
        if ($penjualan->id_pelanggan !== session('pelanggan_id')) {
            abort(403);
        }

        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($penjualan->bukti_bayar) {
            Storage::disk('public')->delete($penjualan->bukti_bayar);
        }

        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        $penjualan->update([
            'bukti_bayar' => $path,
            'tgl_bayar' => now(),
        ]);

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diupload! Admin akan memverifikasi pembayaran Anda.');
    }
}
