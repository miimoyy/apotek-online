<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JenisObatController extends Controller
{
    public function index()
    {
        $jenisObat = JenisObat::withCount('obat')->latest()->paginate(15);
        return view('admin.jenis-obat.index', compact('jenisObat'));
    }

    public function create()
    {
        return view('admin.jenis-obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|string|max:255',
            'deskripsi_jenis' => 'nullable|string',
            'image_url' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image_url')) {
            $validated['image_url'] = $request->file('image_url')->store('jenis-obat', 'public');
        }

        JenisObat::create($validated);

        return redirect()->route('admin.jenis-obat.index')->with('success', 'Jenis obat berhasil ditambahkan.');
    }

    public function edit(JenisObat $jenisObat)
    {
        return view('admin.jenis-obat.edit', compact('jenisObat'));
    }

    public function update(Request $request, JenisObat $jenisObat)
    {
        $validated = $request->validate([
            'jenis' => 'required|string|max:255',
            'deskripsi_jenis' => 'nullable|string',
            'image_url' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image_url')) {
            if ($jenisObat->image_url) {
                Storage::disk('public')->delete($jenisObat->image_url);
            }
            $validated['image_url'] = $request->file('image_url')->store('jenis-obat', 'public');
        }

        $jenisObat->update($validated);

        return redirect()->route('admin.jenis-obat.index')->with('success', 'Jenis obat berhasil diupdate.');
    }

    public function destroy(JenisObat $jenisObat)
    {
        if ($jenisObat->image_url) {
            Storage::disk('public')->delete($jenisObat->image_url);
        }

        $jenisObat->delete();

        return redirect()->route('admin.jenis-obat.index')->with('success', 'Jenis obat berhasil dihapus.');
    }
}
