<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Konsinyasi UMKM</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { margin: 0; font-size: 17px; text-transform: uppercase; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #475569; }
        .meta { margin-bottom: 14px; font-size: 11px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .table th, .table td { border: 1px solid #cbd5e1; padding: 6px; }
        .table th { background-color: #f1f5f9; text-align: left; font-size: 10px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals td { background-color: #f8fafc; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Rekapitulasi Konsinyasi UMKM</h1>
        <p>Periode Pelunasan: {{ \Carbon\Carbon::parse($tglAwal)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tglAkhir)->format('d/m/Y') }}</p>
    </div>

    <div class="meta">
        <strong>Filter Mitra Toko:</strong> {{ $selectedMitra ? $selectedMitra->nama_toko : 'Semua Mitra Toko' }}<br>
        <strong>Dicetak Pada:</strong> {{ now()->format('d/m/Y H:i') }} WIB
    </div>

    <table class="table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 18%;">Kode Transaksi</th>
                <th style="width: 12%;">Tgl Lunas</th>
                <th>Mitra Toko</th>
                <th class="text-right">Setoran Mitra</th>
                <th class="text-right">Kerugian Rusak</th>
                <th class="text-right">Laba Bersih</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->kode_transaksi }}</td>
                    <td>{{ $item->tgl_lunas ? $item->tgl_lunas->format('d/m/Y') : '-' }}</td>
                    <td>{{ $item->mitraToko->nama_toko ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($item->total_tagihan_mitra, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->kerugian_rusak, 0, ',', '.') }}</td>
                    <td class="text-right">
                        {{ ($item->total_laba_bersih < 0 ? '-Rp ' : 'Rp ') . number_format(abs($item->total_laba_bersih), 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data transaksi lunas pada periode ini.</td>
                </tr>
            @endforelse
            <tr class="totals">
                <td colspan="4" class="text-right">TOTAL AKUMULASI</td>
                <td class="text-right">Rp {{ number_format($totalSetoran, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($totalKerugianRusak, 0, ',', '.') }}</td>
                <td class="text-right">
                    {{ ($totalLabaBersih < 0 ? '-Rp ' : 'Rp ') . number_format(abs($totalLabaBersih), 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>
