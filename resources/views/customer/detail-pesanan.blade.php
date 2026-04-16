@extends('layouts.customer')
@section('title', 'Detail Pesanan #' . $penjualan->id)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="{{ route('customer.pesanan') }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-primary-500 mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Kembali ke Pesanan
    </a>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Pesanan #{{ $penjualan->id }}</h1>
                <p class="text-sm text-gray-400">{{ $penjualan->tgl_penjualan->format('d M Y') }}</p>
            </div>
            @php
                $badgeClass = match($penjualan->status_badge) {
                    'success' => 'bg-green-100 text-green-700',
                    'warning' => 'bg-yellow-100 text-yellow-700',
                    'danger' => 'bg-red-100 text-red-700',
                    default => 'bg-blue-100 text-blue-700',
                };
            @endphp
            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold {{ $badgeClass }}">
                {{ $penjualan->status_order }}
            </span>
        </div>

        @if($penjualan->keterangan_status)
            <div class="bg-gray-50 rounded-xl p-4 mb-6 text-sm text-gray-600">
                <strong>Keterangan:</strong> {{ $penjualan->keterangan_status }}
            </div>
        @endif

        <h3 class="font-bold text-gray-900 mb-3">Detail Item</h3>
        <div class="space-y-3 mb-6">
            @foreach($penjualan->detailPenjualan as $detail)
                <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl">
                    <div class="w-16 h-16 bg-white rounded-lg overflow-hidden flex-shrink-0">
                        @if($detail->obat->foto1)
                            <img src="{{ asset('storage/' . $detail->obat->foto1) }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900 text-sm">{{ $detail->obat->nama_obat }}</p>
                        <p class="text-xs text-gray-400">{{ $detail->jumlah_beli }}x @ Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}</p>
                    </div>
                    <p class="font-bold text-gray-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>

        <div class="border-t border-gray-100 pt-4 space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Ongkos Kirim</span><span>Rp {{ number_format($penjualan->ongkos_kirim, 0, ',', '.') }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Biaya Aplikasi</span><span>Rp {{ number_format($penjualan->biaya_app, 0, ',', '.') }}</span></div>
            <div class="flex justify-between font-bold text-lg pt-2 border-t border-gray-100"><span>Total</span><span class="text-primary-600">Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</span></div>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <h3 class="font-bold text-gray-900 mb-3">Pembayaran</h3>
            <p class="text-sm text-gray-600">{{ $penjualan->metodeBayar->metode_pembayaran }}</p>
            <p class="text-xs text-gray-400">{{ $penjualan->metodeBayar->tempat_bayar }} - {{ $penjualan->metodeBayar->no_rekening }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <h3 class="font-bold text-gray-900 mb-3">Pengiriman</h3>
            <p class="text-sm text-gray-600">{{ $penjualan->jenisPengiriman->nama_ekspedisi }}</p>
            <p class="text-xs text-gray-400 capitalize">{{ $penjualan->jenisPengiriman->jenis_kirim }}</p>
            @if($penjualan->pengiriman)
                <div class="mt-3 p-3 bg-gray-50 rounded-lg text-xs">
                    <p><strong>No. Invoice:</strong> {{ $penjualan->pengiriman->no_invoice ?? '-' }}</p>
                    <p><strong>Kurir:</strong> {{ $penjualan->pengiriman->nama_kurir ?? '-' }}</p>
                    <p><strong>Status:</strong> {{ $penjualan->pengiriman->status_kirim }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- BUKTI PEMBAYARAN SECTION --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Bukti Pembayaran
        </h3>

        @if($penjualan->bukti_bayar)
            {{-- Sudah Upload Bukti --}}
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4">
                <div class="flex items-center gap-2 text-green-700 text-sm font-semibold mb-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Bukti pembayaran sudah diupload
                </div>
                <p class="text-xs text-green-600">Diupload pada: {{ $penjualan->tgl_bayar->format('d M Y, H:i') }} WIB</p>
            </div>
            <div class="rounded-xl overflow-hidden border border-gray-200 max-w-sm">
                <img src="{{ asset('storage/' . $penjualan->bukti_bayar) }}" alt="Bukti Pembayaran" class="w-full">
            </div>

            {{-- Bisa re-upload jika masih menunggu konfirmasi --}}
            @if($penjualan->status_order === 'Menunggu Konfirmasi')
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-400 mb-3">Upload ulang jika bukti sebelumnya salah:</p>
                    <form action="{{ route('customer.pesanan.uploadBukti', $penjualan) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-3">
                        @csrf
                        <input type="file" name="bukti_bayar" accept="image/jpeg,image/png" required
                               class="text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                        <button type="submit" class="px-4 py-2 bg-gray-500 text-white rounded-xl text-sm font-semibold hover:bg-gray-600 transition-all">Upload Ulang</button>
                    </form>
                </div>
            @endif

        @else
            {{-- Belum Upload Bukti --}}
            @if(in_array($penjualan->status_order, ['Menunggu Konfirmasi']))
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-6 h-6 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.999L13.732 4.001c-.77-1.333-2.694-1.333-3.464 0L3.34 16.001c-.77 1.332.192 2.999 1.732 2.999z"></path></svg>
                        <div>
                            <p class="text-sm font-semibold text-yellow-800">Silakan upload bukti pembayaran</p>
                            <p class="text-xs text-yellow-600 mt-1">Transfer ke rekening yang tertera di atas, lalu upload bukti transfer di sini agar pesanan Anda segera diproses.</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('customer.pesanan.uploadBukti', $penjualan) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center hover:border-primary-300 transition-colors">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <input type="file" name="bukti_bayar" accept="image/jpeg,image/png" required id="bukti-bayar-input"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-600 hover:file:bg-primary-100">
                        <p class="text-xs text-gray-400 mt-2">Format: JPG, PNG. Maks: 2MB</p>
                    </div>
                    @error('bukti_bayar')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="mt-4 w-full py-3 bg-primary-500 text-white font-bold rounded-xl hover:bg-primary-600 transition-all shadow-lg shadow-primary-500/20 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        Upload Bukti Pembayaran
                    </button>
                </form>
            @else
                <div class="text-center py-6 text-gray-400 text-sm">
                    Tidak ada bukti pembayaran yang diupload.
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
