{{-- Product Card Component --}}
<div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
    <a href="{{ route('customer.obat.detail', $obat) }}">
        <div class="aspect-square bg-gray-50 relative overflow-hidden">
            @if($obat->foto1)
                <img src="{{ asset('storage/' . $obat->foto1) }}" alt="{{ $obat->nama_obat }}"
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            @else
                <div class="flex items-center justify-center h-full">
                    <svg class="w-16 h-16 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                </div>
            @endif
            @if($obat->stok <= 10 && $obat->stok > 0)
                <span class="absolute top-3 left-3 bg-orange-500 text-white text-xs font-bold px-2 py-1 rounded-full">Stok Terbatas</span>
            @endif
        </div>
    </a>
    <div class="p-4">
        <a href="{{ route('customer.obat.detail', $obat) }}">
            <p class="text-xs text-primary-500 font-medium mb-1">{{ $obat->jenisObat->jenis ?? '-' }}</p>
            <h3 class="font-semibold text-gray-900 text-sm line-clamp-2 mb-2 group-hover:text-primary-600 transition-colors">{{ $obat->nama_obat }}</h3>
        </a>
        <div class="flex items-center justify-between">
            <p class="text-lg font-bold text-primary-600">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</p>
        </div>
        @if(session()->has('pelanggan_id'))
            <form action="{{ route('customer.keranjang.tambah') }}" method="POST" class="mt-3">
                @csrf
                <input type="hidden" name="id_obat" value="{{ $obat->id }}">
                <button type="submit" class="w-full py-2.5 bg-primary-500 text-white text-sm font-semibold rounded-xl hover:bg-primary-600 transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                    Tambah Keranjang
                </button>
            </form>
        @else
            <a href="{{ route('customer.login') }}" class="mt-3 block w-full py-2.5 bg-gray-100 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-200 transition-all text-center">
                Login untuk Beli
            </a>
        @endif
    </div>
</div>
