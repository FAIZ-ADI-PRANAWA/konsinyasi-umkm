<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Penitipan Barang - {{ $transaksiTitip->kode_transaksi }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #475569; }
        .meta { width: 100%; margin-bottom: 16px; border-collapse: collapse; }
        .meta td { padding: 4px 0; vertical-align: top; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #cbd5e1; padding: 7px 8px; }
        .table th { background-color: #f1f5f9; text-align: left; font-size: 11px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .signatures { width: 100%; margin-top: 36px; border-collapse: collapse; }
        .signatures td { width: 50%; text-align: center; vertical-align: top; }
        .sig-space { height: 60px; }
        .note { font-size: 11px; color: #475569; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Nota Penitipan Barang (Konsinyasi)</h1>
        <p>Sistem Manajemen Penjualan Konsinyasi UMKM</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width: 55%;">
                <strong>Kode Transaksi:</strong> {{ $transaksiTitip->kode_transaksi }}<br>
                <strong>Mitra Toko:</strong> {{ $transaksiTitip->mitraToko->nama_toko ?? '-' }}<br>
                <strong>Pemilik:</strong> {{ $transaksiTitip->mitraToko->nama_pemilik ?: '-' }}<br>
                <strong>Alamat:</strong> {{ $transaksiTitip->mitraToko->alamat ?? '-' }}
            </td>
            <td style="width: 45%;">
                <strong>Tanggal Titip:</strong> {{ $transaksiTitip->tgl_titip->format('d/m/Y') }}<br>
                <strong>Jatuh Tempo:</strong> {{ $transaksiTitip->tgl_jatuh_tempo->format('d/m/Y') }}<br>
                <strong>Status:</strong> Dititipkan
            </td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 15%;">Kode</th>
                <th>Nama Produk</th>
                <th class="text-right" style="width: 18%;">Harga Titip</th>
                <th class="text-right" style="width: 18%;">Harga Jual</th>
                <th class="text-center" style="width: 14%;">Qty Titip</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksiTitip->detailTitip as $index => $detail)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $detail->produk->kode_produk ?? '-' }}</td>
                    <td>{{ $detail->produk->nama_produk ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($detail->harga_titip_saat_titip, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->harga_jual_saat_titip, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $detail->qty_titip }} {{ $detail->produk->satuan ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($transaksiTitip->catatan)
        <p class="note"><strong>Catatan:</strong> {{ $transaksiTitip->catatan }}</p>
    @endif

    <table class="signatures">
        <tr>
            <td>
                Pengirim (Pihak UMKM),
                <div class="sig-space"></div>
                ( _________________________ )
            </td>
            <td>
                Penerima (Pihak Warung/Toko),
                <div class="sig-space"></div>
                ( {{ $transaksiTitip->mitraToko->nama_pemilik ?: '_________________________' }} )
            </td>
        </tr>
    </table>
</body>
</html>
