@extends('layouts.app')

@section('title', 'Buat Penitipan Baru')
@section('header', 'Buat Transaksi Penitipan Baru')

@section('content')
    <div class="max-w-4xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('transaksi-titip.store') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label for="mitra_toko_id" class="block text-sm font-medium text-slate-700 mb-1">
                        Mitra Toko <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="mitra_toko_id"
                        name="mitra_toko_id"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                        <option value="">-- Pilih Mitra Toko --</option>
                        @foreach ($mitraToko as $mitra)
                            <option value="{{ $mitra->id }}" {{ old('mitra_toko_id') == $mitra->id ? 'selected' : '' }}>
                                {{ $mitra->nama_toko }} ({{ $mitra->tipe_komisi === 'selisih_harga' ? 'Selisih Harga' : 'Persentase ' . rtrim(rtrim(number_format($mitra->nilai_komisi, 2, ',', '.'), '0'), ',') . '%' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tgl_titip" class="block text-sm font-medium text-slate-700 mb-1">
                        Tanggal Titip <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="tgl_titip"
                        name="tgl_titip"
                        value="{{ old('tgl_titip', $defaultTglTitip) }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>

                <div>
                    <label for="tgl_jatuh_tempo" class="block text-sm font-medium text-slate-700 mb-1">
                        Tanggal Jatuh Tempo <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="tgl_jatuh_tempo"
                        name="tgl_jatuh_tempo"
                        value="{{ old('tgl_jatuh_tempo', $defaultTglJatuhTempo) }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="catatan" class="block text-sm font-medium text-slate-700 mb-1">
                        Catatan (Opsional)
                    </label>
                    <textarea
                        id="catatan"
                        name="catatan"
                        rows="2"
                        placeholder="Catatan tambahan pengiriman atau kesepakatan..."
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >{{ old('catatan') }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800">Daftar Produk yang Dititipkan</h3>
                        <p class="text-xs text-slate-500">Pilih produk dan masukkan jumlah sesuai sisa stok gudang.</p>
                    </div>
                    <button
                        type="button"
                        id="add-item-btn"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-slate-800 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-700 transition-colors"
                    >
                        + Tambah Baris Produk
                    </button>
                </div>

                <div id="items-container" class="space-y-3">
                    @php
                        $oldItems = old('items', [['produk_id' => '', 'qty_titip' => 1]]);
                    @endphp

                    @foreach ($oldItems as $index => $oldItem)
                        <div class="item-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-start rounded-lg border border-slate-200 bg-slate-50 p-3">
                            <div class="sm:col-span-7">
                                <label class="block text-xs font-medium text-slate-600 mb-1">Produk</label>
                                <select
                                    name="items[{{ $index }}][produk_id]"
                                    required
                                    class="produk-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                >
                                    <option value="" data-stok="0" data-satuan="">-- Pilih Produk --</option>
                                    @foreach ($produk as $p)
                                        <option
                                            value="{{ $p->id }}"
                                            data-stok="{{ $p->stok_gudang }}"
                                            data-satuan="{{ $p->satuan }}"
                                            {{ ($oldItem['produk_id'] ?? '') == $p->id ? 'selected' : '' }}
                                        >
                                            {{ $p->kode_produk }} - {{ $p->nama_produk }} (Stok: {{ $p->stok_gudang }} {{ $p->satuan }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-3">
                                <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah Titip</label>
                                <input
                                    type="number"
                                    name="items[{{ $index }}][qty_titip]"
                                    value="{{ $oldItem['qty_titip'] ?? 1 }}"
                                    min="1"
                                    required
                                    class="qty-input w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                >
                                <p class="stok-hint text-[11px] text-slate-500 mt-1"></p>
                            </div>

                            <div class="sm:col-span-2 sm:pt-6 flex justify-end">
                                <button
                                    type="button"
                                    class="remove-item-btn rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-700 hover:bg-red-100"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('transaksi-titip.index') }}"
                   class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">
                    Simpan Transaksi Penitipan
                </button>
            </div>
        </form>
    </div>

    <template id="item-row-template">
        <div class="item-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-start rounded-lg border border-slate-200 bg-slate-50 p-3">
            <div class="sm:col-span-7">
                <label class="block text-xs font-medium text-slate-600 mb-1">Produk</label>
                <select
                    name="items[__INDEX__][produk_id]"
                    required
                    class="produk-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                >
                    <option value="" data-stok="0" data-satuan="">-- Pilih Produk --</option>
                    @foreach ($produk as $p)
                        <option
                            value="{{ $p->id }}"
                            data-stok="{{ $p->stok_gudang }}"
                            data-satuan="{{ $p->satuan }}"
                        >
                            {{ $p->kode_produk }} - {{ $p->nama_produk }} (Stok: {{ $p->stok_gudang }} {{ $p->satuan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-3">
                <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah Titip</label>
                <input
                    type="number"
                    name="items[__INDEX__][qty_titip]"
                    value="1"
                    min="1"
                    required
                    class="qty-input w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                >
                <p class="stok-hint text-[11px] text-slate-500 mt-1"></p>
            </div>

            <div class="sm:col-span-2 sm:pt-6 flex justify-end">
                <button
                    type="button"
                    class="remove-item-btn rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-700 hover:bg-red-100"
                >
                    Hapus
                </button>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('items-container');
        const addBtn = document.getElementById('add-item-btn');
        const template = document.getElementById('item-row-template');
        let nextIndex = container.querySelectorAll('.item-row').length;

        function updateRowState(row) {
            const select = row.querySelector('.produk-select');
            const qtyInput = row.querySelector('.qty-input');
            const hint = row.querySelector('.stok-hint');
            const selectedOption = select.options[select.selectedIndex];

            if (selectedOption && selectedOption.value !== '') {
                const stok = parseInt(selectedOption.dataset.stok || '0', 10);
                const satuan = selectedOption.dataset.satuan || '';
                qtyInput.max = stok;
                hint.textContent = `Sisa stok: ${stok} ${satuan}`;
                hint.className = stok < 1
                    ? 'stok-hint text-[11px] text-red-600 mt-1 font-medium'
                    : 'stok-hint text-[11px] text-slate-500 mt-1';
            } else {
                qtyInput.removeAttribute('max');
                hint.textContent = '';
            }
        }

        function refreshRemoveButtons() {
            const rows = container.querySelectorAll('.item-row');
            rows.forEach((row) => {
                const btn = row.querySelector('.remove-item-btn');
                btn.disabled = rows.length <= 1;
                btn.classList.toggle('opacity-50', rows.length <= 1);
                btn.classList.toggle('cursor-not-allowed', rows.length <= 1);
            });
        }

        function bindRowEvents(row) {
            const select = row.querySelector('.produk-select');
            const removeBtn = row.querySelector('.remove-item-btn');

            select.addEventListener('change', () => updateRowState(row));
            removeBtn.addEventListener('click', () => {
                if (container.querySelectorAll('.item-row').length > 1) {
                    row.remove();
                    refreshRemoveButtons();
                }
            });

            updateRowState(row);
        }

        container.querySelectorAll('.item-row').forEach(bindRowEvents);
        refreshRemoveButtons();

        addBtn.addEventListener('click', function () {
            const html = template.innerHTML.replace(/__INDEX__/g, nextIndex++);
            const wrapper = document.createElement('div');
            wrapper.innerHTML = html.trim();
            const newRow = wrapper.firstElementChild;
            container.appendChild(newRow);
            bindRowEvents(newRow);
            refreshRemoveButtons();
        });
    });
</script>
@endpush
