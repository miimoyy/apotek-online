<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengiriman;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PengirimanController extends Controller
{
    public function index()
    {
        $pengiriman = Pengiriman::with('penjualan.pelanggan')
            ->latest()
            ->paginate(15);
        return view('admin.pengiriman.index', compact('pengiriman'));
    }

    public function create(Penjualan $penjualan)
    {
        $noInvoice = $this->generateInvoiceNumber();
        return view('admin.pengiriman.create', compact('penjualan', 'noInvoice'));
    }

    private function generateInvoiceNumber()
    {
        $today = now()->format('Ymd');
        $prefix = 'INV-' . $today . '-';

        $lastInvoice = Pengiriman::where('no_invoice', 'like', $prefix . '%')
            ->orderBy('no_invoice', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice->no_invoice, -5);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 5, '0', STR_PAD_LEFT);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_penjualan' => 'required|exists:penjualan,id',
            'no_invoice' => 'required|string|unique:pengiriman,no_invoice',
            'tgl_kirim' => 'required|date',
            'nama_kurir' => 'nullable|string',
            'telpon_kurir' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        $validated['status_kirim'] = 'Sedang Dikirim';

        Pengiriman::create($validated);

        Penjualan::find($request->id_penjualan)->update([
            'status_order' => 'Menunggu Kurir',
        ]);

        return redirect()->route('admin.pengiriman.index')->with('success', 'Pengiriman berhasil dicatat.');
    }

    public function updateStatus(Request $request, Pengiriman $pengiriman)
    {
        $request->validate([
            'status_kirim' => 'required|in:Sedang Dikirim,Tiba Di Tujuan',
            'tgl_tiba' => 'nullable|date',
            'bukti_foto' => 'nullable|image|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $data = $request->only('status_kirim', 'tgl_tiba', 'keterangan');

        if ($request->hasFile('bukti_foto')) {
            $data['bukti_foto'] = $request->file('bukti_foto')->store('pengiriman', 'public');
        }

        $pengiriman->update($data);

        if ($request->status_kirim === 'Tiba Di Tujuan') {
            $pengiriman->penjualan->update(['status_order' => 'Selesai']);
        }

        return redirect()->back()->with('success', 'Status pengiriman berhasil diupdate.');
    }
}
