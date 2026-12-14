@extends('layouts.app')

@section('title', 'Produk & Stok')
@section('header', 'Master Produk & Stok Gudang')

@section('content')
    @if ($errors->has('jumlah_tambah'))
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            {{ $errors->first('jumlah_tambah') }}
        </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="p-4 sm:p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <form method="GET" action="{{ route('produk.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari kode atau nama produk..."
                    class="w-full sm:w-64 rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                >
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700 transition-colors">
                    Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('produk.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route('produk.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Produk</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 font-semibold">Kode</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold">Nama Produk</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold">Satuan</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold text-right">Harga Modal</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold text-right">Harga Titip</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold text-right">Harga Jual</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold text-center">Stok Gudang</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($produk as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 sm:px-6 py-4 font-mono text-xs font-semibold text-slate-700">
                                {{ $item->kode_produk }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 font-medium text-slate-900">
                                {{ $item->nama_produk }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-slate-600">
                                {{ $item->satuan }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-right text-slate-700 whitespace-nowrap">
                                Rp {{ number_format($item->harga_modal, 0, ',', '.') }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-right text-slate-700 whitespace-nowrap">
                                Rp {{ number_format($item->harga_titip, 0, ',', '.') }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-right font-medium text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-center whitespace-nowrap">
                                @if ($item->stok_gudang < 10)
                                    <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20">
                                        {{ $item->stok_gudang }} {{ $item->satuan }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        {{ $item->stok_gudang }} {{ $item->satuan }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            onclick="openTambahStokModal('{{ route('produk.tambah-stok', $item) }}', '{{ addslashes($item->nama_produk) }}', '{{ addslashes($item->satuan) }}', {{ $item->stok_gudang }})"
                                            class="rounded-lg bg-amber-50 border border-amber-200 px-3 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-100">
                                        + Stok
                                    </button>
                                    <a href="{{ route('produk.edit', $item) }}"
                                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                        Ubah
                                    </a>
                                    <form method="POST" action="{{ route('produk.destroy', $item) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($item->nama_produk) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-500">
                                Belum ada data produk yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($produk->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-slate-200">
                {{ $produk->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah Stok Produksi -->
    <div id="tambah-stok-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-slate-200 p-6">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 class="text-base font-semibold text-slate-800">Tambah Stok Produksi</h3>
                <button type="button" onclick="closeTambahStokModal()" class="text-slate-400 hover:text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="tambah-stok-form" method="POST" action="" class="mt-4 space-y-4">
                @csrf
                <div>
                    <p class="text-sm text-slate-600">Produk: <span id="modal-produk-nama" class="font-semibold text-slate-800"></span></p>
                    <p class="text-xs text-slate-500 mt-0.5">Stok gudang saat ini: <span id="modal-stok-saat-ini" class="font-medium"></span></p>
                </div>

                <div>
                    <label for="jumlah_tambah" class="block text-sm font-medium text-slate-700 mb-1">
                        Jumlah Tambahan Stok (<span id="modal-produk-satuan"></span>) <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        id="jumlah_tambah"
                        name="jumlah_tambah"
                        min="1"
                        required
                        placeholder="Contoh: 25"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeTambahStokModal()"
                            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">
                        Simpan Tambahan Stok
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openTambahStokModal(actionUrl, namaProduk, satuan, stokSaatIni) {
        const modal = document.getElementById('tambah-stok-modal');
        document.getElementById('tambah-stok-form').action = actionUrl;
        document.getElementById('modal-produk-nama').textContent = namaProduk;
        document.getElementById('modal-produk-satuan').textContent = satuan;
        document.getElementById('modal-stok-saat-ini').textContent = stokSaatIni + ' ' + satuan;
        document.getElementById('jumlah_tambah').value = '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.getElementById('jumlah_tambah').focus();
    }

    function closeTambahStokModal() {
        const modal = document.getElementById('tambah-stok-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
