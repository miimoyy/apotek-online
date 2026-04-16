@extends('layouts.admin')
@section('title', 'Jenis Obat')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h3 class="text-lg font-bold text-gray-900">Daftar Jenis Obat</h3>
    <a href="{{ route('admin.jenis-obat.create') }}" class="px-5 py-2.5 bg-primary-500 text-white rounded-xl text-sm font-semibold hover:bg-primary-600 transition-all flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Jenis
    </a>
</div>
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50"><tr>
            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Jenis</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Deskripsi</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Jumlah Obat</th>
            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
        </tr></thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($jenisObat as $item)
                <tr class="hover:bg-gray-50"><td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $item->jenis }}</td><td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($item->deskripsi_jenis, 60) }}</td><td class="px-6 py-4"><span class="badge bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">{{ $item->obat_count }}</span></td>
                <td class="px-6 py-4 text-right"><div class="flex items-center justify-end gap-2"><a href="{{ route('admin.jenis-obat.edit', $item) }}" class="p-2 text-gray-400 hover:text-primary-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg></a><form action="{{ route('admin.jenis-obat.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin?')">@csrf @method('DELETE')<button class="p-2 text-gray-400 hover:text-red-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button></form></div></td></tr>
            @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $jenisObat->links() }}</div>
@endsection
