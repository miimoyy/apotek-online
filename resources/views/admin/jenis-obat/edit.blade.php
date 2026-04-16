@extends('layouts.admin')
@section('title', 'Edit Jenis Obat')
@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.jenis-obat.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-primary-500 mb-6"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>Kembali</a>
    <div class="bg-white rounded-2xl border border-gray-100 p-8">
        <form action="{{ route('admin.jenis-obat.update', $jenisObat) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="space-y-5">
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Nama Jenis *</label><input type="text" name="jenis" value="{{ old('jenis', $jenisObat->jenis) }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label><textarea name="deskripsi_jenis" rows="3" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">{{ old('deskripsi_jenis', $jenisObat->deskripsi_jenis) }}</textarea></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Gambar</label>
                    @if($jenisObat->image_url)<div class="mb-2"><img src="{{ asset('storage/' . $jenisObat->image_url) }}" class="w-16 h-16 object-cover rounded-lg"></div>@endif
                    <input type="file" name="image_url" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-primary-50 file:text-primary-600"></div>
            </div>
            <div class="flex gap-3 mt-8"><button type="submit" class="px-8 py-3 bg-primary-500 text-white font-bold rounded-xl hover:bg-primary-600 transition-all">Update</button><a href="{{ route('admin.jenis-obat.index') }}" class="px-8 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200 transition-all">Batal</a></div>
        </form>
    </div>
</div>
@endsection
