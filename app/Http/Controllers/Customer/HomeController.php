<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\JenisObat;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $jenisObat = JenisObat::withCount('obat')->get();
        $obatPopuler = Obat::with('jenisObat')
            ->where('stok', '>', 0)
            ->latest()
            ->take(8)
            ->get();
        $obatPromo = Obat::with('jenisObat')
            ->where('stok', '>', 0)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('customer.home', compact('jenisObat', 'obatPopuler', 'obatPromo'));
    }

    public function katalog(Request $request)
    {
        $query = Obat::with('jenisObat')->where('stok', '>', 0);

        if ($request->search) {
            $query->where('nama_obat', 'like', "%{$request->search}%");
        }
        if ($request->jenis) {
            $query->where('idjenis', $request->jenis);
        }
        if ($request->sort === 'harga_asc') {
            $query->orderBy('harga_jual', 'asc');
        } elseif ($request->sort === 'harga_desc') {
            $query->orderBy('harga_jual', 'desc');
        } else {
            $query->latest();
        }

        $obat = $query->paginate(12);
        $jenisObat = JenisObat::all();

        return view('customer.katalog', compact('obat', 'jenisObat'));
    }

    public function detailObat(Obat $obat)
    {
        $obat->load('jenisObat');
        $obatSerupa = Obat::where('idjenis', $obat->idjenis)
            ->where('id', '!=', $obat->id)
            ->where('stok', '>', 0)
            ->take(4)
            ->get();

        return view('customer.detail-obat', compact('obat', 'obatSerupa'));
    }
}
