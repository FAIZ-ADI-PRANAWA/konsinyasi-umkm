@extends('layouts.app')

@section('title', 'Proses Penagihan & Retur ' . $transaksiTitip->kode_transaksi)
@section('header', 'Proses Penagihan & Rekap Retur')

@section('content')
    @php
        $mitra = $transaksiTitip->mitraToko;
        $persenLabel = fmod($mitra->nilai_komisi, 1) == 0
            ? number_format($mitra->nilai_komisi, 0, ',', '.')
            : number_format($mitra->nilai_komisi, 1, ',', '.');
    @endphp

    <div class="space-y-6">
        <!-- Info Mitra & Transaksi -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-200">
                <div>
                    <h2 class="text-lg font-bold font-mono text-slate-900">{{ $transaksiTitip->kode_transaksi }}</h2>
                    <p class="text-sm text-slate-600 mt-0.5">
                        Mitra Toko: <span class="font-semibold text-slate-900">{{ $mitra->nama_toko }}</span>
                        @if ($mitra->nama_pemilik)
                            ({{ $mitra->nama_pemilik }})
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    @if ($mitra->tipe_komisi === 'selisih_harga')
                        <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/20">
                            Skema Komisi: Selisih Harga
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700 ring-1 ring-inset ring-purple-600/20">
                            Skema Komisi: Persentase {{ $persenLabel }}%
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 text-sm">
                <div>
                    <p class="text-xs text-slate-500">Tanggal Titip</p>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $transaksiTitip->tgl_titip->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Tanggal Jatuh Tempo</p>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $transaksiTitip->tgl_jatuh_tempo->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Rumus Perhitungan</p>
                    <p class="text-xs text-slate-700 mt-0.5">
                        @if ($mitra->tipe_komisi === 'selisih_harga')
                            Tagihan = Qty Laku × Harga Titip
                        @else
                            Tagihan = (Qty Laku × Harga Jual) − Komisi {{ $persenLabel }}%
                        @endif
                    </p>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Input Retur -->
        <form method="POST" action="{{ route('transaksi-titip.proses-tagihan', $transaksiTitip) }}" id="form-tagihan" class="space-y-6">
            @csrf

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-800">Input Retur Barang & Kalkulasi Tagihan</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Masukkan jumlah barang retur layak jual dan retur rusak (jika ada).</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <label for="tgl_lunas" class="text-sm font-medium text-slate-700 whitespace-nowrap">Tanggal Pelunasan:</label>
                        <input
                            type="date"
                            id="tgl_lunas"
                            name="tgl_lunas"
                            value="{{ old('tgl_lunas', $defaultTglLunas) }}"
                            required
                            class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                        >
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="px-4 sm:px-6 py-3 font-semibold">Nama Produk</th>
                                <th class="px-4 sm:px-6 py-3 font-semibold text-center">Qty Titip</th>
                                <th class="px-4 sm:px-6 py-3 font-semibold text-center w-36">Qty Retur Layak</th>
                                <th class="px-4 sm:px-6 py-3 font-semibold text-center w-36">Qty Retur Rusak</th>
                                <th class="px-4 sm:px-6 py-3 font-semibold text-center">Qty Laku</th>
                                <th class="px-4 sm:px-6 py-3 font-semibold text-right">Subtotal Tagihan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($transaksiTitip->detailTitip as $detail)
                                <tr class="retur-row"
                                    data-qty-titip="{{ $detail->qty_titip }}"
                                    data-harga-modal="{{ $detail->harga_modal_saat_titip }}"
                                    data-harga-titip="{{ $detail->harga_titip_saat_titip }}"
                                    data-harga-jual="{{ $detail->harga_jual_saat_titip }}">
                                    <td class="px-4 sm:px-6 py-4">
                                        <div class="font-medium text-slate-900">{{ $detail->produk->nama_produk ?? '-' }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5">
                                            Harga Titip: Rp {{ number_format($detail->harga_titip_saat_titip, 0, ',', '.') }}
                                            | Jual: Rp {{ number_format($detail->harga_jual_saat_titip, 0, ',', '.') }}
                                        </div>
                                        <p class="row-warning hidden text-xs font-medium text-red-600 mt-1">
                                            Total retur melebihi Qty Titip!
                                        </p>
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-center font-semibold text-slate-800 whitespace-nowrap">
                                        {{ $detail->qty_titip }} {{ $detail->produk->satuan ?? '' }}
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-center">
                                        <input
                                            type="number"
                                            name="items[{{ $detail->id }}][qty_retur_layak]"
                                            value="{{ old("items.{$detail->id}.qty_retur_layak", 0) }}"
                                            min="0"
                                            max="{{ $detail->qty_titip }}"
                                            required
                                            class="input-retur-layak w-24 text-center rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                        >
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-center">
                                        <input
                                            type="number"
                                            name="items[{{ $detail->id }}][qty_retur_rusak]"
                                            value="{{ old("items.{$detail->id}.qty_retur_rusak", 0) }}"
                                            min="0"
                                            max="{{ $detail->qty_titip }}"
                                            required
                                            class="input-retur-rusak w-24 text-center rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                        >
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-center font-bold text-emerald-700 whitespace-nowrap">
                                        <span class="qty-laku-display">{{ $detail->qty_titip }}</span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-right font-semibold text-slate-900 whitespace-nowrap">
                                        <span class="subtotal-tagihan-display">Rp 0</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Ringkasan Real-Time -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Setoran Mitra</p>
                    <p id="total-setoran-display" class="text-2xl font-bold text-slate-900 mt-1">Rp 0</p>
                    <p class="text-xs text-slate-500 mt-1">Uang yang wajib disetor warung ke UMKM</p>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Komisi Mitra</p>
                    <p id="total-komisi-display" class="text-2xl font-bold text-blue-700 mt-1">Rp 0</p>
                    <p class="text-xs text-slate-500 mt-1">Keuntungan pihak warung/mitra</p>
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Estimasi Laba Bersih</p>
                    <p id="estimasi-laba-display" class="text-2xl font-bold text-emerald-700 mt-1">Rp 0</p>
                    <p class="text-xs text-slate-500 mt-1">Setelah potong HPP laku & kerugian rusak</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('transaksi-titip.show', $transaksiTitip) }}"
                   class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" id="submit-tagihan-btn"
                        class="rounded-lg bg-emerald-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">
                    Simpan Pelunasan & Rekap Retur
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tipeKomisi = @json($mitra->tipe_komisi);
        const nilaiKomisi = Number(@json((float) $mitra->nilai_komisi));
        const rows = document.querySelectorAll('.retur-row');
        const totalSetoranEl = document.getElementById('total-setoran-display');
        const totalKomisiEl = document.getElementById('total-komisi-display');
        const estimasiLabaEl = document.getElementById('estimasi-laba-display');
        const submitBtn = document.getElementById('submit-tagihan-btn');

        function formatRupiah(angka) {
            const isNegative = angka < 0;
            const formatted = Math.abs(Math.round(angka)).toLocaleString('id-ID');
            return (isNegative ? '-Rp ' : 'Rp ') + formatted;
        }

        function recalculate() {
            let totalSetoran = 0;
            let totalKomisi = 0;
            let totalLaba = 0;
            let hasError = false;

            rows.forEach((row) => {
                const qtyTitip = parseInt(row.dataset.qtyTitip, 10) || 0;
                const hargaModal = parseInt(row.dataset.hargaModal, 10) || 0;
                const hargaTitip = parseInt(row.dataset.hargaTitip, 10) || 0;
                const hargaJual = parseInt(row.dataset.hargaJual, 10) || 0;

                const inputLayak = row.querySelector('.input-retur-layak');
                const inputRusak = row.querySelector('.input-retur-rusak');
                const qtyLakuEl = row.querySelector('.qty-laku-display');
                const subtotalEl = row.querySelector('.subtotal-tagihan-display');
                const warningEl = row.querySelector('.row-warning');

                const returLayak = Math.max(0, parseInt(inputLayak.value, 10) || 0);
                const returRusak = Math.max(0, parseInt(inputRusak.value, 10) || 0);
                const totalRetur = returLayak + returRusak;

                if (totalRetur > qtyTitip) {
                    hasError = true;
                    warningEl.classList.remove('hidden');
                    row.classList.add('bg-red-50/60');
                    qtyLakuEl.textContent = '0';
                    subtotalEl.textContent = formatRupiah(0);
                    return;
                }

                warningEl.classList.add('hidden');
                row.classList.remove('bg-red-50/60');

                const qtyLaku = qtyTitip - totalRetur;
                let subtotalTagihan = 0;
                let subtotalKomisi = 0;

                if (tipeKomisi === 'selisih_harga') {
                    subtotalTagihan = qtyLaku * hargaTitip;
                    subtotalKomisi = qtyLaku * (hargaJual - hargaTitip);
                } else {
                    const omzetKotor = qtyLaku * hargaJual;
                    subtotalKomisi = Math.round(omzetKotor * (nilaiKomisi / 100));
                    subtotalTagihan = omzetKotor - subtotalKomisi;
                }

                const modalTerjual = qtyLaku * hargaModal;
                const kerugianRusak = returRusak * hargaModal;
                const subtotalLaba = subtotalTagihan - modalTerjual - kerugianRusak;

                qtyLakuEl.textContent = qtyLaku;
                subtotalEl.textContent = formatRupiah(subtotalTagihan);

                totalSetoran += subtotalTagihan;
                totalKomisi += subtotalKomisi;
                totalLaba += subtotalLaba;
            });

            totalSetoranEl.textContent = formatRupiah(totalSetoran);
            totalKomisiEl.textContent = formatRupiah(totalKomisi);
            estimasiLabaEl.textContent = formatRupiah(totalLaba);

            estimasiLabaEl.classList.toggle('text-red-600', totalLaba < 0);
            estimasiLabaEl.classList.toggle('text-emerald-700', totalLaba >= 0);

            submitBtn.disabled = hasError;
            submitBtn.classList.toggle('opacity-50', hasError);
            submitBtn.classList.toggle('cursor-not-allowed', hasError);
        }

        rows.forEach((row) => {
            row.querySelector('.input-retur-layak').addEventListener('input', recalculate);
            row.querySelector('.input-retur-rusak').addEventListener('input', recalculate);
        });

        recalculate();
    });
</script>
@endpush
