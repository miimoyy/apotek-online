<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MetodeBayar;
use Illuminate\Http\Request;

class MetodeBayarController extends Controller
{
    public function index()
    {
        $metodeBayar = MetodeBayar::latest()->paginate(15);
        return view('admin.metode-bayar.index', compact('metodeBayar'));
    }

    public function create()
    {
        return view('admin.metode-bayar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'metode_pembayaran' => 'required|string|max:255',
            'tempat_bayar' => 'required|string|max:255',
            'no_rekening' => 'required|string|max:255',
            'url_logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('url_logo')) {
            $validated['url_logo'] = $request->file('url_logo')->store('metode-bayar', 'public');
        }

        MetodeBayar::create($validated);

        return redirect()->route('admin.metode-bayar.index')->with('success', 'Metode bayar berhasil ditambahkan.');
    }

    public function edit(MetodeBayar $metodeBayar)
    {
        return view('admin.metode-bayar.edit', compact('metodeBayar'));
    }

    public function update(Request $request, MetodeBayar $metodeBayar)
    {
        $validated = $request->validate([
            'metode_pembayaran' => 'required|string|max:255',
            'tempat_bayar' => 'required|string|max:255',
            'no_rekening' => 'required|string|max:255',
            'url_logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('url_logo')) {
            $validated['url_logo'] = $request->file('url_logo')->store('metode-bayar', 'public');
        }

        $metodeBayar->update($validated);

        return redirect()->route('admin.metode-bayar.index')->with('success', 'Metode bayar berhasil diupdate.');
    }

    public function destroy(MetodeBayar $metodeBayar)
    {
        $metodeBayar->delete();
        return redirect()->route('admin.metode-bayar.index')->with('success', 'Metode bayar berhasil dihapus.');
    }
}
