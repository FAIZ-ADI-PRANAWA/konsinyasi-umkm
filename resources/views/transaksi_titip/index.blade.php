@extends('layouts.app')

@section('title', 'Transaksi Penitipan')
@section('header', 'Daftar Transaksi Penitipan')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="p-4 sm:p-6 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <form method="GET" action="{{ route('transaksi-titip.index') }}" class="flex flex-wrap items-center gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari kode transaksi / mitra..."
                    class="w-full sm:w-60 rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                >
                <select
                    name="status"
                    class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                >
                    <option value="">Semua Status</option>
                    <option value="dititipkan" {{ $status === 'dititipkan' ? 'selected' : '' }}>Dititipkan</option>
                    <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                </select>
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700 transition-colors">
                    Filter
                </button>
                @if ($search !== '' || $status !== '')
                    <a href="{{ route('transaksi-titip.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route('transaksi-titip.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Buat Penitipan Baru</span>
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
                        <th class="px-4 sm:px-6 py-3 font-semibold text-center">Status Tagihan</th>
                        <th class="px-4 sm:px-6 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($transaksi as $item)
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
                            <td class="px-4 sm:px-6 py-4 text-slate-600 whitespace-nowrap">
                                {{ $item->tgl_jatuh_tempo->format('d/m/Y') }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-center whitespace-nowrap">
                                @if ($item->status_tagihan === 'dititipkan')
                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-600/20">
                                        Dititipkan
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        Lunas
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('transaksi-titip.show', $item) }}"
                                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                        Detail
                                    </a>

                                    @if ($item->status_tagihan === 'dititipkan')
                                        <a href="{{ route('transaksi-titip.tagih', $item) }}"
                                           class="rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">
                                            Proses Tagih/Retur
                                        </a>

                                        <form method="POST" action="{{ route('transaksi-titip.destroy', $item) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus transaksi {{ $item->kode_transaksi }}? Stok gudang akan dikembalikan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                Belum ada data transaksi penitipan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transaksi->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-slate-200">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>
@endsection
