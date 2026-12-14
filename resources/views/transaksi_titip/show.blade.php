@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaksiTitip->kode_transaksi)
@section('header', 'Detail Transaksi Penitipan')

@section('content')
    <div class="space-y-6">
        <!-- Ringkasan Header -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-slate-200">
                <div>
                    <div class="flex items-center gap-3">
                        <h2 class="text-xl font-bold font-mono text-slate-900">{{ $transaksiTitip->kode_transaksi }}</h2>
                        @if ($transaksiTitip->status_tagihan === 'dititipkan')
                            <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-600/20">
                                Dititipkan
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                Lunas
                            </span>
                        @endif
                    </div>
                    <p class="text-sm text-slate-500 mt-1">
                        Mitra Toko: <span class="font-semibold text-slate-800">{{ $transaksiTitip->mitraToko->nama_toko ?? '-' }}</span>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('transaksi-titip.index') }}"
                       class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Kembali
                    </a>

                    <a href="{{ route('transaksi-titip.pdf', $transaksiTitip) }}"
                       target="_blank"
                       class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
                        Cetak Nota PDF
                    </a>

                    @if ($transaksiTitip->status_tagihan === 'dititipkan')
                        <a href="{{ route('transaksi-titip.tagih', $transaksiTitip) }}"
                           class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">
                            Proses Tagih / Retur
                        </a>
                    @elseif (! empty($waUrl))
                        <a href="{{ $waUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 transition-colors">
                            Kirim Rincian ke WhatsApp
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-5 text-sm">
                <div>
                    <p class="text-xs text-slate-500">Tanggal Titip</p>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $transaksiTitip->tgl_titip->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Tanggal Jatuh Tempo</p>
                    <p class="font-semibold text-slate-800 mt-0.5">{{ $transaksiTitip->tgl_jatuh_tempo->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Skema Komisi Mitra</p>
                    <p class="font-semibold text-slate-800 mt-0.5">
                        @if ($transaksiTitip->mitraToko && $transaksiTitip->mitraToko->tipe_komisi === 'persentase')
                            Persentase ({{ rtrim(rtrim(number_format($transaksiTitip->mitraToko->nilai_komisi, 2, ',', '.'), '0'), ',') }}%)
                        @else
                            Selisih Harga
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Tanggal Lunas</p>
                    <p class="font-semibold text-slate-800 mt-0.5">
                        {{ $transaksiTitip->tgl_lunas ? $transaksiTitip->tgl_lunas->format('d/m/Y') : '-' }}
                    </p>
                </div>
            </div>

            @if ($transaksiTitip->catatan)
                <div class="mt-4 pt-4 border-t border-slate-100 text-sm">
                    <p class="text-xs text-slate-500">Catatan</p>
                    <p class="text-slate-700 mt-0.5">{{ $transaksiTitip->catatan }}</p>
                </div>
            @endif
        </div>

        <!-- Tabel Item -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-base font-semibold text-slate-800">Rincian Barang yang Dititipkan</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 font-semibold">Produk</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold text-right">Harga Titip</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold text-right">Harga Jual</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold text-center">Qty Titip</th>
                            @if ($transaksiTitip->status_tagihan === 'lunas')
                                <th class="px-4 sm:px-6 py-3 font-semibold text-center">Retur Layak</th>
                                <th class="px-4 sm:px-6 py-3 font-semibold text-center">Retur Rusak</th>
                                <th class="px-4 sm:px-6 py-3 font-semibold text-center">Laku</th>
                                <th class="px-4 sm:px-6 py-3 font-semibold text-right">Subtotal Tagihan</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($transaksiTitip->detailTitip as $detail)
                            <tr>
                                <td class="px-4 sm:px-6 py-4">
                                    <div class="font-medium text-slate-900">{{ $detail->produk->nama_produk ?? '-' }}</div>
                                    <div class="text-xs text-slate-500 font-mono">{{ $detail->produk->kode_produk ?? '' }}</div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-right text-slate-700 whitespace-nowrap">
                                    Rp {{ number_format($detail->harga_titip_saat_titip, 0, ',', '.') }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-right text-slate-700 whitespace-nowrap">
                                    Rp {{ number_format($detail->harga_jual_saat_titip, 0, ',', '.') }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-center font-semibold text-slate-800 whitespace-nowrap">
                                    {{ $detail->qty_titip }} {{ $detail->produk->satuan ?? '' }}
                                </td>
                                @if ($transaksiTitip->status_tagihan === 'lunas')
                                    <td class="px-4 sm:px-6 py-4 text-center text-slate-700">{{ $detail->qty_retur_layak }}</td>
                                    <td class="px-4 sm:px-6 py-4 text-center text-red-600">{{ $detail->qty_retur_rusak }}</td>
                                    <td class="px-4 sm:px-6 py-4 text-center font-semibold text-emerald-700">{{ $detail->qty_laku }}</td>
                                    <td class="px-4 sm:px-6 py-4 text-right font-semibold text-slate-900 whitespace-nowrap">
                                        Rp {{ number_format($detail->subtotal_tagihan, 0, ',', '.') }}
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($transaksiTitip->status_tagihan === 'lunas')
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="text-slate-500">Total Tagihan Mitra:</span>
                        <span class="ml-2 font-bold text-slate-900">Rp {{ number_format($transaksiTitip->total_tagihan_mitra, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500">Total Komisi Mitra:</span>
                        <span class="ml-2 font-bold text-slate-900">Rp {{ number_format($transaksiTitip->total_komisi_mitra, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500">Total Laba Bersih UMKM:</span>
                        <span class="ml-2 font-bold text-emerald-700">Rp {{ number_format($transaksiTitip->total_laba_bersih, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
