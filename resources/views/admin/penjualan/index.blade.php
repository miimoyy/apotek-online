@extends('layouts.admin')
@section('title', 'Penjualan')
@section('content')
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <form action="{{ route('admin.penjualan.index') }}" method="GET" class="flex gap-3">
        <select name="status" class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach(['Menunggu Konfirmasi','Diproses','Menunggu Kurir','Selesai','Dibatalkan Pembeli','Dibatalkan Penjual','Bermasalah'] as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
    </form>
</div>
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <table class="w-full"><thead class="bg-gray-50"><tr><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">#</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Pelanggan</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Total</th><th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th><th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th></tr></thead>
    <tbody class="divide-y divide-gray-50">
        @forelse($penjualan as $item)
        @php $bc = match($item->status_badge) { 'success' => 'bg-green-100 text-green-700', 'warning' => 'bg-yellow-100 text-yellow-700', 'danger' => 'bg-red-100 text-red-700', default => 'bg-blue-100 text-blue-700' }; @endphp
        <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $item->id }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ $item->pelanggan->nama_pelanggan ?? '-' }}</td>
            <td class="px-6 py-4 text-sm text-gray-600">{{ $item->tgl_penjualan->format('d/m/Y') }}</td>
            <td class="px-6 py-4 text-sm font-semibold">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
            <td class="px-6 py-4">
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $bc }}">{{ $item->status_order }}</span>
                @if($item->bukti_bayar)
                    <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700" title="Bukti bayar sudah diupload">💳 ✓</span>
                @elseif($item->status_order === 'Menunggu Konfirmasi')
                    <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-500" title="Belum upload bukti bayar">💳 ✗</span>
                @endif
            </td>
            <td class="px-6 py-4 text-right"><a href="{{ route('admin.penjualan.show', $item) }}" class="text-sm text-primary-500 font-semibold">Detail →</a></td>
        </tr>
        @empty <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400">Belum ada data.</td></tr> @endforelse
    </tbody></table>
</div>
<div class="mt-6">{{ $penjualan->withQueryString()->links() }}</div>
@endsection
