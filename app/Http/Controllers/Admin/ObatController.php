<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\JenisObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $query = Obat::with('jenisObat');

        if ($request->search) {
            $query->where('nama_obat', 'like', "%{$request->search}%");
        }
        if ($request->jenis) {
            $query->where('idjenis', $request->jenis);
        }

        $obat = $query->latest()->paginate(15);
        $jenisObat = JenisObat::all();

        return view('admin.obat.index', compact('obat', 'jenisObat'));
    }

    public function create()
    {
        $jenisObat = JenisObat::all();
        return view('admin.obat.create', compact('jenisObat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'idjenis' => 'required|exists:jenis_obat,id',
            'harga_jual' => 'required|numeric|min:0',
            'deskripsi_obat' => 'nullable|string',
            'foto1' => 'nullable|image|max:2048',
            'foto2' => 'nullable|image|max:2048',
            'foto3' => 'nullable|image|max:2048',
            'stok' => 'required|integer|min:0',
        ]);

        for ($i = 1; $i <= 3; $i++) {
            if ($request->hasFile("foto{$i}")) {
                $validated["foto{$i}"] = $request->file("foto{$i}")->store('obat', 'public');
            }
        }

        Obat::create($validated);

        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        $jenisObat = JenisObat::all();
        return view('admin.obat.edit', compact('obat', 'jenisObat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'idjenis' => 'required|exists:jenis_obat,id',
            'harga_jual' => 'required|numeric|min:0',
            'deskripsi_obat' => 'nullable|string',
            'foto1' => 'nullable|image|max:2048',
            'foto2' => 'nullable|image|max:2048',
            'foto3' => 'nullable|image|max:2048',
            'stok' => 'required|integer|min:0',
        ]);

        for ($i = 1; $i <= 3; $i++) {
            if ($request->hasFile("foto{$i}")) {
                if ($obat->{"foto{$i}"}) {
                    Storage::disk('public')->delete($obat->{"foto{$i}"});
                }
                $validated["foto{$i}"] = $request->file("foto{$i}")->store('obat', 'public');
            }
        }

        $obat->update($validated);

        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil diupdate.');
    }

    public function destroy(Obat $obat)
    {
        for ($i = 1; $i <= 3; $i++) {
            if ($obat->{"foto{$i}"}) {
                Storage::disk('public')->delete($obat->{"foto{$i}"});
            }
        }

        $obat->delete();

        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil dihapus.');
    }
}
