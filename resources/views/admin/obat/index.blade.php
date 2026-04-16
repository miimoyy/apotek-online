@extends('layouts.admin')
@section('title', 'Data Obat')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <form action="{{ route('admin.obat.index') }}" method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari obat..."
               class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent w-64">
        <select name="jenis" class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500">
            <option value="">Semua Jenis</option>
            @foreach($jenisObat as $jenis)
                <option value="{{ $jenis->id }}" {{ request('jenis') == $jenis->id ? 'selected' : '' }}>{{ $jenis->jenis }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-xl text-sm font-semibold hover:bg-primary-600 transition-all">Cari</button>
    </form>
    @if(auth()->user()->hasAccess(['admin','pemilik','apoteker']))
    <a href="{{ route('admin.obat.create') }}" class="px-5 py-2.5 bg-primary-500 text-white rounded-xl text-sm font-semibold hover:bg-primary-600 transition-all flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Obat
    </a>
    @endif
</div>

<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Obat</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Jenis</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Harga</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Stok</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($obat as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                                    @if($item->foto1)
                                        <img src="{{ asset('storage/' . $item->foto1) }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ $item->nama_obat }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $item->jenisObat->jenis ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $item->stok <= 10 ? ($item->stok <= 5 ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700') : 'bg-green-100 text-green-700' }}">
                                {{ $item->stok }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if(auth()->user()->hasAccess(['admin','pemilik','apoteker']))
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.obat.edit', $item) }}" class="p-2 text-gray-400 hover:text-primary-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.obat.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin hapus obat ini?')">
                                    @csrf @method('DELETE')
                                    <button class="p-2 text-gray-400 hover:text-red-500 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400">Belum ada data obat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6">{{ $obat->withQueryString()->links() }}</div>
@endsection
