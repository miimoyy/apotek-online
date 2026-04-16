<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Distributor;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    public function index()
    {
        $distributor = Distributor::latest()->paginate(15);
        return view('admin.distributor.index', compact('distributor'));
    }

    public function create()
    {
        return view('admin.distributor.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_distributor' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        Distributor::create($validated);

        return redirect()->route('admin.distributor.index')->with('success', 'Distributor berhasil ditambahkan.');
    }

    public function edit(Distributor $distributor)
    {
        return view('admin.distributor.edit', compact('distributor'));
    }

    public function update(Request $request, Distributor $distributor)
    {
        $validated = $request->validate([
            'nama_distributor' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        $distributor->update($validated);

        return redirect()->route('admin.distributor.index')->with('success', 'Distributor berhasil diupdate.');
    }

    public function destroy(Distributor $distributor)
    {
        $distributor->delete();

        return redirect()->route('admin.distributor.index')->with('success', 'Distributor berhasil dihapus.');
    }
}
