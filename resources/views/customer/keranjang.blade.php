@extends('layouts.customer')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Keranjang Belanja</h1>

    @if($keranjang->count() > 0)
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-4">
                @foreach($keranjang as $item)
                    <div class="bg-white rounded-2xl border border-gray-100 p-4 flex gap-4 items-center animate-fade-in">
                        <div class="w-20 h-20 bg-gray-50 rounded-xl overflow-hidden flex-shrink-0">
                            @if($item->obat->foto1)
                                <img src="{{ asset('storage/' . $item->obat->foto1) }}" alt="" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full">
                                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 text-sm truncate">{{ $item->obat->nama_obat }}</h3>
                            <p class="text-primary-600 font-bold mt-1">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        </div>
                        <form action="{{ route('customer.keranjang.update', $item) }}" method="POST" class="flex items-center gap-2">
                            @csrf @method('PATCH')
                            <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                                <button type="submit" name="jumlah" value="{{ max(1, $item->jumlah_order - 1) }}" class="px-3 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 font-bold text-sm">-</button>
                                <span class="px-3 py-1 text-sm font-semibold">{{ $item->jumlah_order }}</span>
                                <button type="submit" name="jumlah" value="{{ $item->jumlah_order + 1 }}" class="px-3 py-1 bg-gray-50 hover:bg-gray-100 text-gray-600 font-bold text-sm">+</button>
                            </div>
                        </form>
                        <p class="font-bold text-gray-900 w-28 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        <form action="{{ route('customer.keranjang.hapus', $item) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
                    <h3 class="font-bold text-gray-900 mb-4">Ringkasan Belanja</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Total item ({{ $keranjang->sum('jumlah_order') }})</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <hr class="border-gray-100">
                        <div class="flex justify-between font-bold text-lg text-gray-900">
                            <span>Total</span>
                            <span class="text-primary-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <a href="{{ route('customer.checkout') }}" class="mt-6 block w-full py-3 bg-primary-500 text-white font-bold rounded-xl hover:bg-primary-600 transition-all text-center shadow-lg shadow-primary-500/20">
                        Checkout
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-20">
            <svg class="w-24 h-24 text-gray-200 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path></svg>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Keranjang Kosong</h2>
            <p class="text-gray-400 mb-6">Belum ada item di keranjang belanja Anda.</p>
            <a href="{{ route('customer.katalog') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-500 text-white font-semibold rounded-xl hover:bg-primary-600 transition-all">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection
