@extends('layouts.customer')
@section('title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Profil Saya</h1>

    <form action="{{ route('customer.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
            <h3 class="font-bold text-gray-900 mb-4">Informasi Pribadi</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" name="no_telp" value="{{ old('no_telp', $pelanggan->no_telp) }}"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto Profil</label>
                    <input type="file" name="foto" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-primary-50 file:text-primary-600 hover:file:bg-primary-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto KTP</label>
                    <input type="file" name="url_ktp" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-primary-50 file:text-primary-600 hover:file:bg-primary-100">
                </div>
            </div>
        </div>

        {{-- 3 Alamat --}}
        @for($i = 1; $i <= 3; $i++)
            <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
                <h3 class="font-bold text-gray-900 mb-4">Alamat {{ $i }}</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                        <input type="text" name="alamat{{ $i }}" value="{{ old("alamat{$i}", $pelanggan->{"alamat{$i}"}) }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Jl. Contoh No. 123">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kota</label>
                        <input type="text" name="kota{{ $i }}" value="{{ old("kota{$i}", $pelanggan->{"kota{$i}"}) }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Propinsi</label>
                        <input type="text" name="propinsi{{ $i }}" value="{{ old("propinsi{$i}", $pelanggan->{"propinsi{$i}"}) }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Pos</label>
                        <input type="text" name="kodepos{{ $i }}" value="{{ old("kodepos{$i}", $pelanggan->{"kodepos{$i}"}) }}"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>
            </div>
        @endfor

        <button type="submit" class="w-full py-4 bg-primary-500 text-white font-bold rounded-xl hover:bg-primary-600 transition-all shadow-lg text-lg">
            Simpan Profil
        </button>
    </form>
</div>
@endsection
