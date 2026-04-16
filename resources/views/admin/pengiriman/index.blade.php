@extends('layouts.admin')
@section('title', 'Pengiriman')
@section('content')
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <table class="w-full"><thead class="bg-gray-50"><tr><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Invoice</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Order #</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Pelanggan</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Kirim</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Kurir</th></tr></thead>
    <tbody class="divide-y divide-gray-50">
        @forelse($pengiriman as $item)
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $item->no_invoice ?? '-' }}</td>
            <td class="px-6 py-4 text-sm">#{{ $item->id_penjualan }}</td>
            <td class="px-6 py-4 text-sm">{{ $item->penjualan->pelanggan->nama_pelanggan ?? '-' }}</td>
            <td class="px-6 py-4 text-sm">{{ $item->tgl_kirim ? $item->tgl_kirim->format('d/m/Y') : '-' }}</td>
            <td class="px-6 py-4"><span class="px-3 py-1 rounded-full text-xs font-bold {{ $item->status_kirim == 'Tiba Di Tujuan' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">{{ $item->status_kirim }}</span></td>
            <td class="px-6 py-4 text-sm">{{ $item->nama_kurir ?? '-' }}</td>
        </tr>
        @empty <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400">Belum ada data.</td></tr> @endforelse
    </tbody></table>
</div>
<div class="mt-6">{{ $pengiriman->links() }}</div>
@endsection
