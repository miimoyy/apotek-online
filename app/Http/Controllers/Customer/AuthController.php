<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('pelanggan_id')) {
            return redirect()->route('customer.home');
        }
        return view('customer.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $pelanggan = Pelanggan::where('email', $request->email)->first();

        if ($pelanggan && Hash::check($request->password, $pelanggan->katakunci)) {
            session(['pelanggan_id' => $pelanggan->id, 'pelanggan_nama' => $pelanggan->nama_pelanggan]);
            return redirect()->route('customer.home');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('customer.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'email' => 'required|email|unique:pelanggan,email',
            'password' => 'required|string|min:6|confirmed',
            'no_telp' => 'nullable|string|max:20',
        ]);

        $pelanggan = Pelanggan::create([
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'email' => $validated['email'],
            'katakunci' => Hash::make($validated['password']),
            'no_telp' => $validated['no_telp'],
        ]);

        session(['pelanggan_id' => $pelanggan->id, 'pelanggan_nama' => $pelanggan->nama_pelanggan]);

        return redirect()->route('customer.home')->with('success', 'Registrasi berhasil!');
    }

    public function logout()
    {
        session()->forget(['pelanggan_id', 'pelanggan_nama']);
        return redirect()->route('customer.home');
    }
}
