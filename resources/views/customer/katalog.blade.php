@extends('layouts.customer')
@section('title', 'Katalog Obat')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('customer.home') }}" class="hover:text-primary-500">Beranda</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <span class="text-gray-900 font-medium">Katalog Obat</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Sidebar Filter --}}
        <aside class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-2xl border border-gray-100 p-6 sticky top-24">
                <h3 class="font-bold text-gray-900 mb-4">Filter</h3>
                <form action="{{ route('customer.katalog') }}" method="GET">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    <div class="mb-4">
                        <label class="text-sm font-medium text-gray-700 mb-2 block">Kategori</label>
                        <select name="jenis" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="">Semua Kategori</option>
                            @foreach($jenisObat as $jenis)
                                <option value="{{ $jenis->id }}" {{ request('jenis') == $jenis->id ? 'selected' : '' }}>{{ $jenis->jenis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="text-sm font-medium text-gray-700 mb-2 block">Urutkan</label>
                        <select name="sort" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="">Terbaru</option>
                            <option value="harga_asc" {{ request('sort') == 'harga_asc' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="harga_desc" {{ request('sort') == 'harga_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-primary-500 text-white font-semibold rounded-xl hover:bg-primary-600 transition-all text-sm">
                        Terapkan Filter
                    </button>
                </form>
            </div>
        </aside>

        {{-- Product Grid --}}
        <div class="flex-1">
            @if(request('search'))
                <p class="text-gray-500 mb-4">Hasil pencarian untuk "<span class="font-semibold text-gray-900">{{ request('search') }}</span>"</p>
            @endif

            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @forelse($obat as $item)
                    @include('components.card-obat', ['obat' => $item])
                @empty
                    <div class="col-span-full text-center py-16">
                        <svg class="w-20 h-20 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Produk tidak ditemukan</h3>
                        <p class="text-gray-400">Coba ubah kata kunci atau filter pencarian.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $obat->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
