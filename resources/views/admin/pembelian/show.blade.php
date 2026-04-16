@extends('layouts.admin')
@section('title', 'Detail Pembelian')
@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.pembelian.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-primary-500 mb-6"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>Kembali</a>
    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-4">
        <div class="grid grid-cols-3 gap-4 mb-6"><div><p class="text-xs text-gray-400">No. Nota</p><p class="font-bold text-gray-900">{{ $pembelian->nonota }}</p></div><div><p class="text-xs text-gray-400">Tanggal</p><p class="font-bold text-gray-900">{{ $pembelian->tgl_pembelian->format('d/m/Y') }}</p></div><div><p class="text-xs text-gray-400">Distributor</p><p class="font-bold text-gray-900">{{ $pembelian->distributor->nama_distributor }}</p></div></div>
        <table class="w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Obat</th><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Jumlah</th><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Harga</th><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Subtotal</th></tr></thead>
        <tbody class="divide-y divide-gray-50">@foreach($pembelian->detailPembelian as $d)<tr><td class="px-4 py-3 text-sm">{{ $d->obat->nama_obat }}</td><td class="px-4 py-3 text-sm">{{ $d->jumlah_beli }}</td><td class="px-4 py-3 text-sm">Rp {{ number_format($d->harga_beli, 0, ',', '.') }}</td><td class="px-4 py-3 text-sm font-semibold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td></tr>@endforeach</tbody>
        <tfoot><tr class="bg-gray-50"><td colspan="3" class="px-4 py-3 text-sm font-bold text-right">Total:</td><td class="px-4 py-3 text-sm font-bold text-primary-600">Rp {{ number_format($pembelian->total_bayar, 0, ',', '.') }}</td></tr></tfoot></table>
    </div>
</div>
@endsection
