@extends('layouts.admin')
@section('title', 'Input Pembelian')
@section('content')
<div class="max-w-4xl">
    <a href="{{ route('admin.pembelian.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-primary-500 mb-6"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>Kembali</a>
    <div class="bg-white rounded-2xl border border-gray-100 p-8">
        <form action="{{ route('admin.pembelian.store') }}" method="POST" id="formPembelian">@csrf
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div><label class="block text-sm font-medium text-gray-700 mb-2">No. Nota *</label><input type="text" name="nonota" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Tanggal *</label><input type="date" name="tgl_pembelian" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Distributor *</label><select name="id_distributor" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500"><option value="">Pilih</option>@foreach($distributor as $d)<option value="{{ $d->id }}">{{ $d->nama_distributor }}</option>@endforeach</select></div>
            </div>

            <h3 class="font-bold text-gray-900 mb-4">Item Pembelian</h3>
            <div id="items-container">
                <div class="grid grid-cols-12 gap-3 mb-3 items-end item-row">
                    <div class="col-span-5"><label class="block text-xs font-medium text-gray-500 mb-1">Obat</label><select name="items[0][id_obat]" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500"><option value="">Pilih Obat</option>@foreach($obat as $o)<option value="{{ $o->id }}">{{ $o->nama_obat }}</option>@endforeach</select></div>
                    <div class="col-span-2"><label class="block text-xs font-medium text-gray-500 mb-1">Jumlah</label><input type="number" name="items[0][jumlah_beli]" min="1" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500"></div>
                    <div class="col-span-3"><label class="block text-xs font-medium text-gray-500 mb-1">Harga Beli</label><input type="number" name="items[0][harga_beli]" min="0" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500"></div>
                    <div class="col-span-2"><button type="button" onclick="addItem()" class="w-full px-3 py-2 bg-medical-green text-white rounded-lg text-sm font-semibold hover:bg-green-700">+ Item</button></div>
                </div>
            </div>

            <div class="flex gap-3 mt-8"><button type="submit" class="px-8 py-3 bg-primary-500 text-white font-bold rounded-xl hover:bg-primary-600">Simpan Pembelian</button></div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let itemCount = 1;
function addItem() {
    const container = document.getElementById('items-container');
    const html = `<div class="grid grid-cols-12 gap-3 mb-3 items-end item-row">
        <div class="col-span-5"><select name="items[${itemCount}][id_obat]" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500"><option value="">Pilih Obat</option>@foreach($obat as $o)<option value="{{ $o->id }}">{{ $o->nama_obat }}</option>@endforeach</select></div>
        <div class="col-span-2"><input type="number" name="items[${itemCount}][jumlah_beli]" min="1" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500"></div>
        <div class="col-span-3"><input type="number" name="items[${itemCount}][harga_beli]" min="0" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary-500"></div>
        <div class="col-span-2"><button type="button" onclick="this.closest('.item-row').remove()" class="w-full px-3 py-2 bg-red-500 text-white rounded-lg text-sm font-semibold hover:bg-red-600">Hapus</button></div>
    </div>`;
    container.insertAdjacentHTML('beforeend', html);
    itemCount++;
}
</script>
@endpush
@endsection
