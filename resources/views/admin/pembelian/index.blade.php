@extends('layouts.admin')
@section('title', 'Pembelian')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h3 class="text-lg font-bold text-gray-900">Daftar Pembelian</h3>
    <a href="{{ route('admin.pembelian.create') }}" class="px-5 py-2.5 bg-primary-500 text-white rounded-xl text-sm font-semibold hover:bg-primary-600 flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg> Input Pembelian
    </a>
</div>
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <table class="w-full"><thead class="bg-gray-50"><tr><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">No. Nota</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Distributor</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Total</th><th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th></tr></thead>
    <tbody class="divide-y divide-gray-50">
        @forelse($pembelian as $item)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $item->nonota }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ $item->tgl_pembelian->format('d/m/Y') }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ $item->distributor->nama_distributor }}</td>
            <td class="px-6 py-4 text-sm font-semibold text-gray-900">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
            <td class="px-6 py-4 text-right"><a href="{{ route('admin.pembelian.show', $item) }}" class="text-sm text-primary-500 font-semibold hover:text-primary-600">Detail →</a></td>
        </tr>
        @empty <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400">Belum ada data.</td></tr> @endforelse
    </tbody></table>
</div>
<div class="mt-6">{{ $pembelian->links() }}</div>
@endsection
