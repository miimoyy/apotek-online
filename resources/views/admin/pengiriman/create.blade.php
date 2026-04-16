@extends('layouts.admin')
@section('title', 'Buat Pengiriman')
@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.penjualan.show', $penjualan) }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-primary-500 mb-6"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>Kembali</a>
    <div class="bg-white rounded-2xl border border-gray-100 p-8">
        <p class="text-sm text-gray-500 mb-6">Pengiriman untuk Order #{{ $penjualan->id }} - {{ $penjualan->pelanggan->nama_pelanggan }}</p>
        <form action="{{ route('admin.pengiriman.store') }}" method="POST">@csrf
            <input type="hidden" name="id_penjualan" value="{{ $penjualan->id }}">
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No. Invoice</label>
                    <div class="relative">
                        <input type="text" name="no_invoice" value="{{ $noInvoice }}" readonly class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm font-mono font-bold text-gray-800 cursor-not-allowed">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-green-600 font-semibold bg-green-50 px-2 py-1 rounded-lg">Auto</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Nomor invoice digenerate otomatis oleh sistem</p>
                </div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Tgl Kirim *</label><input type="date" name="tgl_kirim" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Nama Kurir</label><input type="text" name="nama_kurir" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Telpon Kurir</label><input type="text" name="telpon_kurir" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label><textarea name="keterangan" rows="2" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent"></textarea></div>
            </div>
            <button type="submit" class="mt-8 px-8 py-3 bg-primary-500 text-white font-bold rounded-xl hover:bg-primary-600">Simpan Pengiriman</button>
        </form>
    </div>
</div>
@endsection
