@extends('layouts.admin')
@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 border border-gray-100 animate-fade-in">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-900">{{ number_format($totalObat) }}</p>
        <p class="text-sm text-gray-400 mt-1">Total Obat</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-gray-100 animate-fade-in" style="animation-delay: 0.1s">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-900">{{ number_format($totalPelanggan) }}</p>
        <p class="text-sm text-gray-400 mt-1">Total Pelanggan</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-gray-100 animate-fade-in" style="animation-delay: 0.2s">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-900">{{ number_format($totalPenjualan) }}</p>
        <p class="text-sm text-gray-400 mt-1">Total Penjualan</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-gray-100 animate-fade-in" style="animation-delay: 0.3s">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <p class="text-3xl font-extrabold text-gray-900">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</p>
        <p class="text-sm text-gray-400 mt-1">Pendapatan Bulan Ini</p>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-8">
    {{-- Pesanan Baru --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-900">Pesanan Baru</h3>
            <a href="{{ route('admin.penjualan.index') }}" class="text-sm text-primary-500 hover:text-primary-600 font-semibold">Lihat Semua →</a>
        </div>
        @forelse($pesananBaru as $order)
            <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-yellow-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">#{{ $order->id }} - {{ $order->pelanggan->nama_pelanggan ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <span class="text-sm font-bold text-primary-600">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-400 text-center py-8">Tidak ada pesanan baru.</p>
        @endforelse
    </div>

    {{-- Stok Menipis --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-900">Stok Menipis</h3>
            <a href="{{ route('admin.obat.index') }}" class="text-sm text-primary-500 hover:text-primary-600 font-semibold">Lihat Semua →</a>
        </div>
        @forelse($stokMenipis as $item)
            <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 {{ $item->stok <= 5 ? 'bg-red-50' : 'bg-orange-50' }} rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 {{ $item->stok <= 5 ? 'text-red-500' : 'text-orange-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ $item->nama_obat }}</p>
                        <p class="text-xs text-gray-400">{{ $item->jenisObat->jenis ?? '-' }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $item->stok <= 5 ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700' }}">
                    Stok: {{ $item->stok }}
                </span>
            </div>
        @empty
            <p class="text-sm text-gray-400 text-center py-8">Semua stok obat aman.</p>
        @endforelse
    </div>
</div>
@endsection
