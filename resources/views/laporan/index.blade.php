@extends('layouts.app')

@section('title', 'Laporan Konsinyasi')
@section('header', 'Laporan Konsinyasi')

@section('content')
    <div class="space-y-6">
        <!-- Filter -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 sm:p-6">
            <form method="GET" action="{{ route('laporan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="tgl_awal" class="block text-xs font-medium text-slate-600 mb-1">Tanggal Awal (Lunas)</label>
                    <input
                        type="date"
                        id="tgl_awal"
                        name="tgl_awal"
                        value="{{ $tglAwal }}"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>

                <div>
                    <label for="tgl_akhir" class="block text-xs font-medium text-slate-600 mb-1">Tanggal Akhir (Lunas)</label>
                    <input
                        type="date"
                        id="tgl_akhir"
                        name="tgl_akhir"
                        value="{{ $tglAkhir }}"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>

                <div>
                    <label for="mitra_toko_id" class="block text-xs font-medium text-slate-600 mb-1">Mitra Toko</label>
                    <select
                        id="mitra_toko_id"
                        name="mitra_toko_id"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                        <option value="">Semua Mitra Toko</option>
                        @foreach ($mitraList as $mitra)
                            <option value="{{ $mitra->id }}" {{ (string) $mitraTokoId === (string) $mitra->id ? 'selected' : '' }}>
                                {{ $mitra->nama_toko }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
                        Tampilkan
                    </button>
                    <a href="{{ route('laporan.pdf', ['tgl_awal' => $tglAwal, 'tgl_akhir' => $tglAkhir, 'mitra_toko_id' => $mitraTokoId]) }}"
                       target="_blank"
                       class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors whitespace-nowrap">
                        Cetak Laporan PDF
                    </a>
                </div>
            </form>
        </div>

        <!-- Ringkasan Akumulasi -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Setoran Mitra</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">Rp {{ number_format($totalSetoran, 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Kerugian Retur Rusak</p>
                <p class="text-2xl font-bold text-red-600 mt-1">Rp {{ number_format($totalKerugianRusak, 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Laba Bersih UMKM</p>
                <p class="text-2xl font-bold {{ $totalLabaBersih < 0 ? 'text-red-600' : 'text-emerald-700' }} mt-1">
                    {{ ($totalLabaBersih < 0 ? '-Rp ' : 'Rp ') . number_format(abs($totalLabaBersih), 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- Tabel Transaksi Lunas -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 font-semibold">Kode Transaksi</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold">Tanggal Lunas</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold">Mitra Toko</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold text-right">Setoran Mitra</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold text-right">Kerugian Rusak</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold text-right">Laba Bersih UMKM</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($transaksi as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 sm:px-6 py-4 font-mono text-xs font-semibold text-slate-800 whitespace-nowrap">
                                    {{ $item->kode_transaksi }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $item->tgl_lunas ? $item->tgl_lunas->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 font-medium text-slate-900">
                                    {{ $item->mitraToko->nama_toko ?? '-' }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-right font-medium text-slate-800 whitespace-nowrap">
                                    Rp {{ number_format($item->total_tagihan_mitra, 0, ',', '.') }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-right text-red-600 whitespace-nowrap">
                                    Rp {{ number_format($item->kerugian_rusak, 0, ',', '.') }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-right font-semibold {{ $item->total_laba_bersih < 0 ? 'text-red-600' : 'text-emerald-700' }} whitespace-nowrap">
                                    {{ ($item->total_laba_bersih < 0 ? '-Rp ' : 'Rp ') . number_format(abs($item->total_laba_bersih), 0, ',', '.') }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('transaksi-titip.show', $item) }}"
                                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                    Tidak ada transaksi lunas pada rentang tanggal tersebut.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
