<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Pelunasan Konsinyasi - {{ $transaksiTitip->kode_transaksi }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { margin: 0; font-size: 17px; text-transform: uppercase; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #475569; }
        .meta { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
        .meta td { padding: 3px 0; vertical-align: top; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .table th, .table td { border: 1px solid #cbd5e1; padding: 6px; }
        .table th { background-color: #f1f5f9; text-align: left; font-size: 10px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary { width: 55%; margin-left: auto; border-collapse: collapse; margin-bottom: 20px; }
        .summary td { padding: 5px 8px; border: 1px solid #cbd5e1; }
        .summary tr.total td { background-color: #ecfdf5; font-weight: bold; font-size: 12px; }
        .signatures { width: 100%; margin-top: 28px; border-collapse: collapse; }
        .signatures td { width: 50%; text-align: center; vertical-align: top; }
        .sig-space { height: 55px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Nota Rekapitulasi &amp; Pelunasan Konsinyasi</h1>
        <p>Sistem Manajemen Penjualan Konsinyasi UMKM</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width: 55%;">
                <strong>Kode Transaksi:</strong> {{ $transaksiTitip->kode_transaksi }}<br>
                <strong>Mitra Toko:</strong> {{ $transaksiTitip->mitraToko->nama_toko ?? '-' }}<br>
                <strong>Skema Komisi:</strong>
                @if ($transaksiTitip->mitraToko && $transaksiTitip->mitraToko->tipe_komisi === 'persentase')
                    Persentase ({{ rtrim(rtrim(number_format($transaksiTitip->mitraToko->nilai_komisi, 2, ',', '.'), '0'), ',') }}%)
                @else
                    Selisih Harga
                @endif
            </td>
            <td style="width: 45%;">
                <strong>Tanggal Titip:</strong> {{ $transaksiTitip->tgl_titip->format('d/m/Y') }}<br>
                <strong>Tanggal Lunas:</strong> {{ $transaksiTitip->tgl_lunas ? $transaksiTitip->tgl_lunas->format('d/m/Y') : '-' }}<br>
                <strong>Status:</strong> LUNAS
            </td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th>Nama Produk</th>
                <th class="text-center">Titip</th>
                <th class="text-center">Retur Layak</th>
                <th class="text-center">Retur Rusak</th>
                <th class="text-center">Laku</th>
                <th class="text-right">Komisi Mitra</th>
                <th class="text-right">Subtotal Setoran</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksiTitip->detailTitip as $index => $detail)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $detail->produk->nama_produk ?? '-' }}</td>
                    <td class="text-center">{{ $detail->qty_titip }}</td>
                    <td class="text-center">{{ $detail->qty_retur_layak }}</td>
                    <td class="text-center">{{ $detail->qty_retur_rusak }}</td>
                    <td class="text-center">{{ $detail->qty_laku }}</td>
                    <td class="text-right">Rp {{ number_format($detail->subtotal_komisi, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->subtotal_tagihan, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td>Total Komisi Mitra</td>
            <td class="text-right">Rp {{ number_format($transaksiTitip->total_komisi_mitra, 0, ',', '.') }}</td>
        </tr>
        <tr class="total">
            <td>Total Setoran Mitra (Wajib Bayar)</td>
            <td class="text-right">Rp {{ number_format($transaksiTitip->total_tagihan_mitra, 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="signatures">
        <tr>
            <td>
                Diterima oleh (UMKM),
                <div class="sig-space"></div>
                ( _________________________ )
            </td>
            <td>
                Disetor oleh (Mitra Toko),
                <div class="sig-space"></div>
                ( {{ $transaksiTitip->mitraToko->nama_pemilik ?: '_________________________' }} )
            </td>
        </tr>
    </table>
</body>
</html>
