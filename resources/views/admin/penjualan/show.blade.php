@extends('layouts.admin')
@section('title', 'Detail Penjualan #' . $penjualan->id)
@section('content')
<div class="max-w-4xl">
    <a href="{{ route('admin.penjualan.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-primary-500 mb-6"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>Kembali</a>

    <div class="grid md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <h3 class="font-bold text-gray-900 mb-3">Info Pelanggan</h3>
            <p class="text-sm text-gray-900 font-semibold">{{ $penjualan->pelanggan->nama_pelanggan }}</p>
            <p class="text-sm text-gray-500">{{ $penjualan->pelanggan->email }}</p>
            <p class="text-sm text-gray-500">{{ $penjualan->pelanggan->no_telp }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 p-6">
            <h3 class="font-bold text-gray-900 mb-3">Update Status</h3>
            <form action="{{ route('admin.penjualan.updateStatus', $penjualan) }}" method="POST">@csrf @method('PATCH')
                <select name="status_order" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm mb-3 focus:ring-2 focus:ring-primary-500">
                    @foreach(['Menunggu Konfirmasi','Diproses','Menunggu Kurir','Dibatalkan Penjual','Bermasalah','Selesai'] as $s)
                        <option value="{{ $s }}" {{ $penjualan->status_order == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
                <textarea name="keterangan_status" rows="2" placeholder="Keterangan (opsional)" autocomplete="off" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm mb-3 focus:ring-2 focus:ring-primary-500">{{ $penjualan->keterangan_status }}</textarea>
                <button type="submit" class="w-full py-2 bg-primary-500 text-white font-bold rounded-xl hover:bg-primary-600 text-sm">Update Status</button>
            </form>
        </div>
    </div>

    {{-- BUKTI PEMBAYARAN - SECTION BARU --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
        <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Bukti Pembayaran
        </h3>

        @if($penjualan->bukti_bayar)
            <div class="flex items-center gap-3 mb-4">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-green-100 text-green-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Sudah Upload
                </span>
                <span class="text-xs text-gray-400">{{ $penjualan->tgl_bayar ? $penjualan->tgl_bayar->format('d M Y, H:i') . ' WIB' : '' }}</span>
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="rounded-xl overflow-hidden border border-gray-200">
                    <a href="{{ asset('storage/' . $penjualan->bukti_bayar) }}" target="_blank">
                        <img src="{{ asset('storage/' . $penjualan->bukti_bayar) }}" alt="Bukti Pembayaran" class="w-full hover:opacity-90 transition-opacity">
                    </a>
                    <div class="p-3 bg-gray-50 text-xs text-gray-500 text-center">Klik gambar untuk melihat ukuran penuh</div>
                </div>
                <div class="space-y-3">
                    <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl">
                        <p class="text-xs font-semibold text-blue-700 mb-1">Metode Pembayaran</p>
                        <p class="text-sm text-blue-900">{{ $penjualan->metodeBayar->metode_pembayaran }}</p>
                        <p class="text-xs text-blue-600">{{ $penjualan->metodeBayar->tempat_bayar }} - {{ $penjualan->metodeBayar->no_rekening }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl">
                        <p class="text-xs font-semibold text-gray-700 mb-1">Total yang Harus Dibayar</p>
                        <p class="text-lg font-bold text-primary-600">Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</p>
                    </div>
                    @if($penjualan->status_order === 'Menunggu Konfirmasi')
                        <p class="text-xs text-gray-500 bg-yellow-50 border border-yellow-100 rounded-xl p-3">
                            ⚠️ <strong>Verifikasi</strong>: Cocokkan nominal dan rekening pada bukti transfer dengan data di atas. Jika sesuai, ubah status menjadi <strong>"Diproses"</strong>.
                        </p>
                    @endif
                </div>
            </div>
        @else
            <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-100 rounded-xl">
                <svg class="w-6 h-6 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <p class="text-sm font-semibold text-red-700">Belum ada bukti pembayaran</p>
                    <p class="text-xs text-red-500">Pelanggan belum mengupload bukti transfer. Jangan proses pesanan ini sampai bukti diterima.</p>
                </div>
            </div>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6">
        <h3 class="font-bold text-gray-900 mb-4">Detail Item</h3>
        @foreach($penjualan->detailPenjualan as $d)
        <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                    @if($d->obat->foto1)
                        <img src="{{ asset('storage/' . $d->obat->foto1) }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">{{ $d->obat->nama_obat }}</p>
                    <p class="text-xs text-gray-400">{{ $d->jumlah_beli }}x @ Rp {{ number_format($d->harga_beli, 0, ',', '.') }}</p>
                </div>
            </div>
            <span class="text-sm font-bold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
        </div>
        @endforeach
        <div class="border-t border-gray-100 pt-3 mt-3 space-y-1 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Ongkir</span><span>Rp {{ number_format($penjualan->ongkos_kirim, 0, ',', '.') }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Biaya App</span><span>Rp {{ number_format($penjualan->biaya_app, 0, ',', '.') }}</span></div>
            <div class="flex justify-between font-bold text-lg border-t border-gray-100 pt-2"><span>Total</span><span class="text-primary-600">Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</span></div>
        </div>
    </div>
    @if(!$penjualan->pengiriman && in_array($penjualan->status_order, ['Diproses', 'Menunggu Kurir']))
        <a href="{{ route('admin.pengiriman.create', $penjualan) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-medical-green text-white font-bold rounded-xl hover:bg-green-700">Buat Pengiriman</a>
    @endif
</div>
@endsection
