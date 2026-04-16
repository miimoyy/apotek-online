<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisPengiriman;
use Illuminate\Http\Request;

class JenisPengirimanController extends Controller
{
    public function index()
    {
        $jenisPengiriman = JenisPengiriman::latest()->paginate(15);
        return view('admin.jenis-pengiriman.index', compact('jenisPengiriman'));
    }

    public function create()
    {
        return view('admin.jenis-pengiriman.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_kirim' => 'required|in:ekonomi,kargo,regular,same day,standar',
            'nama_ekspedisi' => 'required|string|max:255',
            'logo_ekspedisi' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo_ekspedisi')) {
            $validated['logo_ekspedisi'] = $request->file('logo_ekspedisi')->store('ekspedisi', 'public');
        }

        JenisPengiriman::create($validated);

        return redirect()->route('admin.jenis-pengiriman.index')->with('success', 'Jenis pengiriman berhasil ditambahkan.');
    }

    public function edit(JenisPengiriman $jenisPengiriman)
    {
        return view('admin.jenis-pengiriman.edit', compact('jenisPengiriman'));
    }

    public function update(Request $request, JenisPengiriman $jenisPengiriman)
    {
        $validated = $request->validate([
            'jenis_kirim' => 'required|in:ekonomi,kargo,regular,same day,standar',
            'nama_ekspedisi' => 'required|string|max:255',
            'logo_ekspedisi' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo_ekspedisi')) {
            $validated['logo_ekspedisi'] = $request->file('logo_ekspedisi')->store('ekspedisi', 'public');
        }

        $jenisPengiriman->update($validated);

        return redirect()->route('admin.jenis-pengiriman.index')->with('success', 'Jenis pengiriman berhasil diupdate.');
    }

    public function destroy(JenisPengiriman $jenisPengiriman)
    {
        $jenisPengiriman->delete();
        return redirect()->route('admin.jenis-pengiriman.index')->with('success', 'Jenis pengiriman berhasil dihapus.');
    }
}
