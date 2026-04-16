@extends('layouts.customer')
@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Pesanan Saya</h1>

    @forelse($penjualan as $order)
        <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-4 animate-fade-in">
            <div class="flex flex-wrap justify-between items-start gap-4 mb-4">
                <div>
                    <p class="text-xs text-gray-400">Pesanan #{{ $order->id }}</p>
                    <p class="text-sm text-gray-600">{{ $order->tgl_penjualan->format('d M Y') }}</p>
                </div>
                @php
                    $badgeClass = match($order->status_badge) {
                        'success' => 'bg-green-100 text-green-700',
                        'warning' => 'bg-yellow-100 text-yellow-700',
                        'danger' => 'bg-red-100 text-red-700',
                        default => 'bg-blue-100 text-blue-700',
                    };
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                    {{ $order->status_order }}
                </span>
            </div>

            <div class="space-y-2 mb-4">
                @foreach($order->detailPenjualan->take(3) as $detail)
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gray-50 rounded-lg overflow-hidden flex-shrink-0">
                            @if($detail->obat->foto1)
                                <img src="{{ asset('storage/' . $detail->obat->foto1) }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $detail->obat->nama_obat }}</p>
                            <p class="text-xs text-gray-400">{{ $detail->jumlah_beli }}x @ Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}</p>
                        </div>
                        <p class="text-sm font-semibold text-gray-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</p>
                    </div>
                @endforeach
                @if($order->detailPenjualan->count() > 3)
                    <p class="text-xs text-gray-400">+{{ $order->detailPenjualan->count() - 3 }} item lainnya</p>
                @endif
            </div>

            <div class="flex justify-between items-center border-t border-gray-100 pt-4">
                <span class="text-sm font-bold text-gray-900">Total: <span class="text-primary-600">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span></span>
                <a href="{{ route('customer.pesanan.detail', $order) }}" class="text-sm text-primary-500 hover:text-primary-600 font-semibold">
                    Lihat Detail →
                </a>
            </div>
        </div>
    @empty
        <div class="text-center py-16">
            <svg class="w-20 h-20 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Pesanan</h2>
            <p class="text-gray-400 mb-6">Anda belum memiliki pesanan.</p>
            <a href="{{ route('customer.katalog') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-500 text-white font-semibold rounded-xl hover:bg-primary-600 transition-all">Mulai Belanja</a>
        </div>
    @endforelse

    <div class="mt-6">{{ $penjualan->links() }}</div>
</div>
@endsection
