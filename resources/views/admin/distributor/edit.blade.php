@extends('layouts.admin')
@section('title', 'Edit Distributor')
@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.distributor.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-primary-500 mb-6"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>Kembali</a>
    <div class="bg-white rounded-2xl border border-gray-100 p-8">
        <form action="{{ route('admin.distributor.update', $distributor) }}" method="POST">@csrf @method('PUT')
            <div class="space-y-5">
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Nama Distributor *</label><input type="text" name="nama_distributor" value="{{ old('nama_distributor', $distributor->nama_distributor) }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Telepon</label><input type="text" name="telepon" value="{{ old('telepon', $distributor->telepon) }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label><textarea name="alamat" rows="3" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent">{{ old('alamat', $distributor->alamat) }}</textarea></div>
            </div>
            <div class="flex gap-3 mt-8"><button type="submit" class="px-8 py-3 bg-primary-500 text-white font-bold rounded-xl hover:bg-primary-600">Update</button><a href="{{ route('admin.distributor.index') }}" class="px-8 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl hover:bg-gray-200">Batal</a></div>
        </form>
    </div>
</div>
@endsection
