@extends('layouts.customer')
@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Checkout</h1>

    <form action="{{ route('customer.checkout.proses') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                {{-- Pilih Alamat --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Pilih Alamat Pengiriman</h3>
                    <div class="space-y-3">
                        @for($i = 1; $i <= 3; $i++)
                            @if($pelanggan->{"alamat{$i}"})
                                <label class="flex items-start gap-3 p-4 border border-gray-200 rounded-xl cursor-pointer hover:border-primary-300 transition-colors">
                                    <input type="radio" name="alamat_index" value="{{ $i }}" {{ $i === 1 ? 'checked' : '' }}
                                           class="mt-1 text-primary-500 focus:ring-primary-500">
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">Alamat {{ $i }}</p>
                                        <p class="text-sm text-gray-600">{{ $pelanggan->{"alamat{$i}"} }}</p>
                                        <p class="text-xs text-gray-400">{{ $pelanggan->{"kota{$i}"} }}, {{ $pelanggan->{"propinsi{$i}"} }} {{ $pelanggan->{"kodepos{$i}"} }}</p>
                                    </div>
                                </label>
                            @endif
                        @endfor
                        @if(!$pelanggan->alamat1)
                            <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-xl text-sm text-yellow-700">
                                <p>Anda belum memiliki alamat tersimpan. <a href="{{ route('customer.profil') }}" class="font-semibold underline">Tambah alamat</a></p>
                            </div>
                            <input type="hidden" name="alamat_index" value="1">
                        @endif
                    </div>
                </div>

                {{-- Metode Pembayaran --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Metode Pembayaran</h3>
                    <div class="space-y-3">
                        @foreach($metodeBayar as $metode)
                            <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl cursor-pointer hover:border-primary-300 transition-colors">
                                <input type="radio" name="id_metode_bayar" value="{{ $metode->id }}" {{ $loop->first ? 'checked' : '' }}
                                       class="text-primary-500 focus:ring-primary-500">
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">{{ $metode->metode_pembayaran }}</p>
                                    <p class="text-xs text-gray-400">{{ $metode->tempat_bayar }} - {{ $metode->no_rekening }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Jenis Pengiriman --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Jenis Pengiriman</h3>
                    <div class="space-y-3">
                        @foreach($jenisPengiriman as $jp)
                            <label class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl cursor-pointer hover:border-primary-300 transition-colors">
                                <input type="radio" name="id_jenis_kirim" value="{{ $jp->id }}" {{ $loop->first ? 'checked' : '' }}
                                       class="text-primary-500 focus:ring-primary-500">
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">{{ $jp->nama_ekspedisi }}</p>
                                    <p class="text-xs text-gray-400 capitalize">{{ $jp->jenis_kirim }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Upload Resep --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Upload Resep Dokter (Opsional)</h3>
                    <input type="file" name="url_resep" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-600 hover:file:bg-primary-100">
                    <p class="text-xs text-gray-400 mt-2">Upload resep jika diperlukan. Format: JPG, PNG. Maks: 2MB</p>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
                    <h3 class="font-bold text-gray-900 mb-4">Ringkasan Pesanan</h3>
                    <div class="space-y-3 mb-4">
                        @foreach($keranjang as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 truncate mr-2">{{ $item->obat->nama_obat }} x{{ $item->jumlah_order }}</span>
                                <span class="font-medium whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <hr class="border-gray-100 my-4">
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Ongkos Kirim</span>
                            <span>Rp 15.000</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Biaya Aplikasi</span>
                            <span>Rp 2.000</span>
                        </div>
                        <hr class="border-gray-100">
                        <div class="flex justify-between font-bold text-lg text-gray-900">
                            <span>Total</span>
                            <span class="text-primary-600">Rp {{ number_format($total + 17000, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <button type="submit" class="mt-6 w-full py-4 bg-primary-500 text-white font-bold rounded-xl hover:bg-primary-600 transition-all shadow-lg shadow-primary-500/20 text-lg">
                        Buat Pesanan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
