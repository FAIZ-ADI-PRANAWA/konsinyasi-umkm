@extends('layouts.app')

@section('title', 'Mitra Toko')
@section('header', 'Master Mitra Toko')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="p-4 sm:p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <form method="GET" action="{{ route('mitra-toko.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nama toko..."
                    class="w-full sm:w-64 rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                >
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700 transition-colors">
                    Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('mitra-toko.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route('mitra-toko.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Mitra Toko</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 font-semibold">Nama Toko</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold">Pemilik & Alamat</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold">Skema Komisi</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold">Status</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold">WhatsApp</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($mitraToko as $mitra)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 sm:px-6 py-4 font-medium text-slate-900">
                                {{ $mitra->nama_toko }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-slate-600">
                                <div class="font-medium text-slate-800">{{ $mitra->nama_pemilik ?: '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5 max-w-xs">{{ $mitra->alamat }}</div>
                            </td>
                            <td class="px-4 sm:px-6 py-4">
                                @if ($mitra->tipe_komisi === 'selisih_harga')
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-600/20">
                                        Selisih Harga
                                    </span>
                                @else
                                    @php
                                        $persen = fmod($mitra->nilai_komisi, 1) == 0
                                            ? number_format($mitra->nilai_komisi, 0, ',', '.')
                                            : number_format($mitra->nilai_komisi, 1, ',', '.');
                                    @endphp
                                    <span class="inline-flex items-center rounded-full bg-purple-50 px-2.5 py-1 text-xs font-medium text-purple-700 ring-1 ring-inset ring-purple-600/20">
                                        Persentase {{ $persen }}%
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 sm:px-6 py-4">
                                @if ($mitra->status_aktif)
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-500/20">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 sm:px-6 py-4">
                                <a href="https://wa.me/{{ $mitra->no_wa }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 rounded-lg bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 hover:bg-green-100 ring-1 ring-inset ring-green-600/20 transition-colors">
                                    <span>Chat WA</span>
                                    <span class="text-green-600 font-normal">({{ $mitra->no_wa }})</span>
                                </a>
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('mitra-toko.edit', $mitra) }}"
                                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                        Ubah
                                    </a>
                                    <form method="POST" action="{{ route('mitra-toko.destroy', $mitra) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus mitra {{ addslashes($mitra->nama_toko) }}?');">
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
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                Belum ada data mitra toko yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($mitraToko->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-slate-200">
                {{ $mitraToko->links() }}
            </div>
        @endif
    </div>
@endsection
