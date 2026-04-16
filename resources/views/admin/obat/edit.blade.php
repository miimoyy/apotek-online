@extends('layouts.admin')
@section('title', 'Edit Obat')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.obat.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-primary-500 mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Kembali
    </a>

    <div class="bg-white rounded-2xl border border-gray-100 p-8">
        <form action="{{ route('admin.obat.update', $obat) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="grid md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Obat *</label>
                    <input type="text" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" required
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Obat *</label>
                    <select name="idjenis" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500">
                        @foreach($jenisObat as $jenis)
                            <option value="{{ $jenis->id }}" {{ old('idjenis', $obat->idjenis) == $jenis->id ? 'selected' : '' }}>{{ $jenis->jenis }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga Jual *</label>
                    <input type="number" name="harga_jual" value="{{ old('harga_jual', $obat->harga_jual) }}" required min="0"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stok *</label>
                    <input type="number" name="stok" value="{{ old('stok', $obat->stok) }}" required min="0"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="deskripsi_obat" rows="4"
                              class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">{{ old('deskripsi_obat', $obat->deskripsi_obat) }}</textarea>
                </div>
                @for($i = 1; $i <= 3; $i++)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto {{ $i }}</label>
                        @if($obat->{"foto{$i}"})
                            <div class="mb-2"><img src="{{ asset('storage/' . $obat->{"foto{$i}"}) }}" class="w-20 h-20 object-cover rounded-lg"></div>
                        @endif
                        <input type="file" name="foto{{ $i }}" accept="image/*"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-primary-50 file:text-primary-600 hover:file:bg-primary-100">
                    </div>
                @endfor
            </div>
            <div class="flex gap-3 mt-8">
                <button type="submit" class="px-8 py-3 bg-primary-500 text-white font-bold rounded-xl hover:bg-primary-600 transition-all">Update</button>
                <a href="{{ route('admin.obat.index') }}" class="px-8 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition-all">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
