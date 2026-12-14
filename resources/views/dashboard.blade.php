@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard Utama')

@section('content')
    <div class="space-y-6">
        <!-- 4 Kartu Ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Mitra Aktif</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($jumlahMitraAktif, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">Warung/toko mitra terdaftar aktif</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Jenis Produk</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalJenisProduk, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">Varian produk makanan ringan</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Transaksi Belum Lunas</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ number_format($transaksiBelumLunas, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-500 mt-1">Penitipan aktif berstatus dititipkan</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Laba Bersih Bulan Ini</p>
                <p class="text-2xl font-bold {{ $labaBersihBulanIni < 0 ? 'text-red-600' : 'text-emerald-700' }} mt-1">
                    {{ ($labaBersihBulanIni < 0 ? '-Rp ' : 'Rp ') . number_format(abs($labaBersihBulanIni), 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Akumulasi transaksi lunas bulan berjalan</p>
            </div>
        </div>

        <!-- Tabel Pengingat Jatuh Tempo -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-800">Pengingat Jatuh Tempo</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Transaksi dititipkan yang sudah lewat atau akan jatuh tempo dalam 3 hari ke depan.</p>
                </div>
                <a href="{{ route('transaksi-titip.index', ['status' => 'dititipkan']) }}"
                   class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="px-4 sm:px-6 py-3 font-semibold">Kode Transaksi</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold">Mitra Toko</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold">Tanggal Titip</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold">Jatuh Tempo</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold text-center">Keterangan</th>
                            <th class="px-4 sm:px-6 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($pengingatJatuhTempo as $item)
                            @php
                                $hariIni = now()->startOfDay();
                                $jatuhTempo = $item->tgl_jatuh_tempo->copy()->startOfDay();
                                $selisihHari = $hariIni->diffInDays($jatuhTempo, false);

                                $pesanWa = "Halo *{$item->mitraToko->nama_toko}*, kami ingin mengingatkan bahwa transaksi konsinyasi *{$item->kode_transaksi}* (titip tanggal {$item->tgl_titip->format('d/m/Y')}) jatuh tempo pada *{$item->tgl_jatuh_tempo->format('d/m/Y')}*. Mohon kesediaannya untuk rekap & penagihan. Terima kasih.";
                                $waLink = 'https://wa.me/' . $item->mitraToko->no_wa . '?text=' . urlencode($pesanWa);
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 sm:px-6 py-4 font-mono text-xs font-semibold text-slate-800 whitespace-nowrap">
                                    {{ $item->kode_transaksi }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 font-medium text-slate-900">
                                    {{ $item->mitraToko->nama_toko ?? '-' }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $item->tgl_titip->format('d/m/Y') }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-slate-800 font-medium whitespace-nowrap">
                                    {{ $item->tgl_jatuh_tempo->format('d/m/Y') }}
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-center whitespace-nowrap">
                                    @if ($selisihHari < 0)
                                        <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20">
                                            Terlambat {{ abs($selisihHari) }} hari
                                        </span>
                                    @elseif ($selisihHari === 0)
                                        <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20">
                                            Jatuh Tempo Hari Ini
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-600/20">
                                            {{ $selisihHari }} hari lagi
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ $waLink }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700 transition-colors">
                                            Kirim Pengingat WA
                                        </a>
                                        <a href="{{ route('transaksi-titip.tagih', $item) }}"
                                           class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                                            Tagih
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                    Tidak ada transaksi yang mendekati atau melewati jatuh tempo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
