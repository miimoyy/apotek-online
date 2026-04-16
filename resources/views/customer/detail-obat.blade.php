@extends('layouts.customer')
@section('title', $obat->nama_obat)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('customer.home') }}" class="hover:text-primary-500">Beranda</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <a href="{{ route('customer.katalog') }}" class="hover:text-primary-500">Katalog</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <span class="text-gray-900 font-medium">{{ $obat->nama_obat }}</span>
    </nav>

    <div class="grid md:grid-cols-2 gap-12">
        {{-- Image Gallery --}}
        <div class="space-y-4">
            <div class="aspect-square bg-gray-50 rounded-3xl overflow-hidden border border-gray-100" id="main-image">
                @if($obat->foto1)
                    <img src="{{ asset('storage/' . $obat->foto1) }}" alt="{{ $obat->nama_obat }}" class="w-full h-full object-cover" id="main-img">
                @else
                    <div class="flex items-center justify-center h-full">
                        <svg class="w-32 h-32 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                @endif
            </div>
            @if($obat->foto2 || $obat->foto3)
                <div class="grid grid-cols-3 gap-3">
                    @foreach(['foto1', 'foto2', 'foto3'] as $foto)
                        @if($obat->$foto)
                            <div class="aspect-square bg-gray-50 rounded-xl overflow-hidden border border-gray-100 cursor-pointer hover:ring-2 hover:ring-primary-500 transition-all"
                                 onclick="document.getElementById('main-img').src='{{ asset('storage/' . $obat->$foto) }}'">
                                <img src="{{ asset('storage/' . $obat->$foto) }}" alt="" class="w-full h-full object-cover">
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Product Info --}}
        <div>
            <span class="inline-flex items-center px-3 py-1 bg-primary-50 text-primary-600 text-sm font-medium rounded-full mb-3">
                {{ $obat->jenisObat->jenis ?? '-' }}
            </span>
            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $obat->nama_obat }}</h1>

            <div class="flex items-center gap-4 mb-6">
                <span class="text-3xl font-extrabold text-primary-600">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</span>
            </div>

            <div class="flex items-center gap-6 mb-6 text-sm">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 {{ $obat->stok > 10 ? 'bg-green-400' : ($obat->stok > 0 ? 'bg-orange-400' : 'bg-red-400') }} rounded-full"></span>
                    <span class="text-gray-600">Stok: <strong>{{ $obat->stok }}</strong></span>
                </div>
            </div>

            @if(session()->has('pelanggan_id'))
                <form action="{{ route('customer.keranjang.tambah') }}" method="POST" class="mb-8">
                    @csrf
                    <input type="hidden" name="id_obat" value="{{ $obat->id }}">
                    <div class="flex items-center gap-4 mb-4">
                        <label class="text-sm font-medium text-gray-700">Jumlah:</label>
                        <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                            <button type="button" onclick="updateQty(-1)" class="px-4 py-2 bg-gray-50 hover:bg-gray-100 transition-colors text-gray-600 font-bold">-</button>
                            <input type="number" name="jumlah" id="qty-input" value="1" min="1" max="{{ $obat->stok }}"
                                   class="w-16 text-center border-0 focus:ring-0 text-sm font-semibold">
                            <button type="button" onclick="updateQty(1)" class="px-4 py-2 bg-gray-50 hover:bg-gray-100 transition-colors text-gray-600 font-bold">+</button>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 py-4 bg-primary-500 text-white font-bold rounded-2xl hover:bg-primary-600 transition-all shadow-lg shadow-primary-500/20 flex items-center justify-center gap-2 text-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                            Tambah ke Keranjang
                        </button>
                    </div>
                </form>
            @else
                <a href="{{ route('customer.login') }}" class="block w-full py-4 bg-primary-500 text-white font-bold rounded-2xl hover:bg-primary-600 transition-all text-center text-lg mb-8">
                    Login untuk Membeli
                </a>
            @endif

            {{-- Description --}}
            <div class="border-t border-gray-100 pt-6">
                <h3 class="text-lg font-bold text-gray-900 mb-3">Deskripsi Produk</h3>
                <div class="prose prose-sm text-gray-600 leading-relaxed">
                    {!! nl2br(e($obat->deskripsi_obat ?? 'Tidak ada deskripsi.')) !!}
                </div>
            </div>
        </div>
    </div>

    {{-- Similar Products --}}
    @if($obatSerupa->count() > 0)
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Produk Serupa</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
                @foreach($obatSerupa as $item)
                    @include('components.card-obat', ['obat' => $item])
                @endforeach
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    function updateQty(change) {
        const input = document.getElementById('qty-input');
        let val = parseInt(input.value) + change;
        if (val < 1) val = 1;
        if (val > parseInt(input.max)) val = parseInt(input.max);
        input.value = val;
    }
</script>
@endpush
@endsection
