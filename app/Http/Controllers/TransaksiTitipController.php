<?php

namespace App\Http\Controllers;

use App\Models\DetailTitip;
use App\Models\MitraToko;
use App\Models\Produk;
use App\Models\TransaksiTitip;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransaksiTitipController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $transaksi = TransaksiTitip::with('mitraToko')
            ->when($status !== '' && in_array($status, ['dititipkan', 'lunas'], true), function ($query) use ($status) {
                $query->where('status_tagihan', $status);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('kode_transaksi', 'like', "%{$search}%")
                        ->orWhereHas('mitraToko', function ($mitraQuery) use ($search) {
                            $mitraQuery->where('nama_toko', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('tgl_titip')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi_titip.index', compact('transaksi', 'status', 'search'));
    }

    public function create(): View
    {
        $mitraToko = MitraToko::where('status_aktif', true)
            ->orderBy('nama_toko')
            ->get();

        $produk = Produk::orderBy('nama_produk')->get();

        $defaultTglTitip = now()->format('Y-m-d');
        $defaultTglJatuhTempo = now()->addDays(7)->format('Y-m-d');

        return view('transaksi_titip.create', compact(
            'mitraToko',
            'produk',
            'defaultTglTitip',
            'defaultTglJatuhTempo'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'mitra_toko_id' => ['required', 'exists:mitra_toko,id'],
                'tgl_titip' => ['required', 'date'],
                'tgl_jatuh_tempo' => ['required', 'date', 'after_or_equal:tgl_titip'],
                'catatan' => ['nullable', 'string'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.produk_id' => ['required', 'exists:produk,id'],
                'items.*.qty_titip' => ['required', 'integer', 'min:1'],
            ],
            [
                'mitra_toko_id.required' => 'Mitra toko wajib dipilih.',
                'mitra_toko_id.exists' => 'Mitra toko tidak ditemukan.',
                'tgl_titip.required' => 'Tanggal titip wajib diisi.',
                'tgl_jatuh_tempo.required' => 'Tanggal jatuh tempo wajib diisi.',
                'tgl_jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh sebelum tanggal titip.',
                'items.required' => 'Minimal harus ada 1 produk yang dititipkan.',
                'items.min' => 'Minimal harus ada 1 produk yang dititipkan.',
                'items.*.produk_id.required' => 'Produk pada setiap baris wajib dipilih.',
                'items.*.produk_id.exists' => 'Produk yang dipilih tidak valid.',
                'items.*.qty_titip.required' => 'Jumlah titip wajib diisi.',
                'items.*.qty_titip.integer' => 'Jumlah titip harus berupa bilangan bulat.',
                'items.*.qty_titip.min' => 'Jumlah titip minimal 1.',
            ]
        );

        // Gabungkan qty jika produk yang sama dipilih pada lebih dari satu baris
        $aggregatedItems = [];
        foreach ($validated['items'] as $item) {
            $produkId = (int) $item['produk_id'];
            $qty = (int) $item['qty_titip'];
            $aggregatedItems[$produkId] = ($aggregatedItems[$produkId] ?? 0) + $qty;
        }

        $transaksi = DB::transaction(function () use ($validated, $aggregatedItems) {
            $produkIds = array_keys($aggregatedItems);
            $produkMap = Produk::whereIn('id', $produkIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($aggregatedItems as $produkId => $qtyTitip) {
                $produk = $produkMap->get($produkId);
                if (! $produk || $qtyTitip > $produk->stok_gudang) {
                    $stokTersedia = $produk ? $produk->stok_gudang : 0;
                    $namaProduk = $produk ? $produk->nama_produk : 'Produk';
                    throw ValidationException::withMessages([
                        'items' => "Stok gudang untuk {$namaProduk} tidak mencukupi (tersedia: {$stokTersedia}, diminta: {$qtyTitip}).",
                    ]);
                }
            }

            $kodeTransaksi = $this->generateKodeTransaksi($validated['tgl_titip']);

            $header = TransaksiTitip::create([
                'kode_transaksi' => $kodeTransaksi,
                'mitra_toko_id' => $validated['mitra_toko_id'],
                'tgl_titip' => $validated['tgl_titip'],
                'tgl_jatuh_tempo' => $validated['tgl_jatuh_tempo'],
                'status_tagihan' => 'dititipkan',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($aggregatedItems as $produkId => $qtyTitip) {
                $produk = $produkMap->get($produkId);

                DetailTitip::create([
                    'transaksi_titip_id' => $header->id,
                    'produk_id' => $produk->id,
                    'harga_modal_saat_titip' => $produk->harga_modal,
                    'harga_titip_saat_titip' => $produk->harga_titip,
                    'harga_jual_saat_titip' => $produk->harga_jual,
                    'qty_titip' => $qtyTitip,
                ]);

                $produk->decrement('stok_gudang', $qtyTitip);
            }

            return $header;
        });

        return redirect()
            ->route('transaksi-titip.show', $transaksi)
            ->with('success', "Transaksi penitipan {$transaksi->kode_transaksi} berhasil disimpan dan stok gudang telah diperbarui.");
    }

    public function show(TransaksiTitip $transaksiTitip): View
    {
        $transaksiTitip->load(['mitraToko', 'detailTitip.produk']);

        $waUrl = null;
        if ($transaksiTitip->status_tagihan === 'lunas' && $transaksiTitip->mitraToko) {
            $lines = [
                "Halo *{$transaksiTitip->mitraToko->nama_toko}*, berikut rincian pelunasan konsinyasi:",
                "Kode Transaksi: *{$transaksiTitip->kode_transaksi}*",
                'Tanggal Titip: ' . $transaksiTitip->tgl_titip->format('d/m/Y'),
                'Tanggal Lunas: ' . ($transaksiTitip->tgl_lunas ? $transaksiTitip->tgl_lunas->format('d/m/Y') : '-'),
                '',
                '*Rincian Barang:*',
            ];

            foreach ($transaksiTitip->detailTitip as $detail) {
                $nama = $detail->produk->nama_produk ?? 'Produk';
                $subtotal = number_format($detail->subtotal_tagihan, 0, ',', '.');
                $lines[] = "- {$nama}: Titip {$detail->qty_titip}, Layak {$detail->qty_retur_layak}, Rusak {$detail->qty_retur_rusak}, Laku *{$detail->qty_laku}* (Rp {$subtotal})";
            }

            $totalSetoran = number_format($transaksiTitip->total_tagihan_mitra, 0, ',', '.');
            $lines[] = '';
            $lines[] = "*Total Setoran Mitra: Rp {$totalSetoran}*";
            $lines[] = 'Terima kasih atas kerja samanya.';

            $waUrl = 'https://wa.me/' . $transaksiTitip->mitraToko->no_wa . '?text=' . urlencode(implode("\n", $lines));
        }

        return view('transaksi_titip.show', compact('transaksiTitip', 'waUrl'));
    }

    public function cetakPdf(TransaksiTitip $transaksiTitip): Response
    {
        $transaksiTitip->load(['mitraToko', 'detailTitip.produk']);

        if ($transaksiTitip->status_tagihan === 'dititipkan') {
            $pdf = Pdf::loadView('transaksi_titip.pdf_titip', compact('transaksiTitip'));

            return $pdf->stream("Nota-Titip-{$transaksiTitip->kode_transaksi}.pdf");
        }

        $pdf = Pdf::loadView('transaksi_titip.pdf_lunas', compact('transaksiTitip'));

        return $pdf->stream("Nota-Lunas-{$transaksiTitip->kode_transaksi}.pdf");
    }

    public function formTagihan(TransaksiTitip $transaksiTitip): View|RedirectResponse
    {
        if ($transaksiTitip->status_tagihan !== 'dititipkan') {
            return redirect()
                ->route('transaksi-titip.show', $transaksiTitip)
                ->with('error', 'Transaksi ini sudah berstatus lunas.');
        }

        $transaksiTitip->load(['mitraToko', 'detailTitip.produk']);
        $defaultTglLunas = now()->format('Y-m-d');

        return view('transaksi_titip.tagih', compact('transaksiTitip', 'defaultTglLunas'));
    }

    public function prosesTagihan(Request $request, TransaksiTitip $transaksiTitip): RedirectResponse
    {
        $validated = $request->validate(
            [
                'tgl_lunas' => ['required', 'date', 'after_or_equal:' . $transaksiTitip->tgl_titip->format('Y-m-d')],
                'items' => ['required', 'array'],
                'items.*.qty_retur_layak' => ['required', 'integer', 'min:0'],
                'items.*.qty_retur_rusak' => ['required', 'integer', 'min:0'],
            ],
            [
                'tgl_lunas.required' => 'Tanggal pelunasan wajib diisi.',
                'tgl_lunas.after_or_equal' => 'Tanggal pelunasan tidak boleh sebelum tanggal titip.',
                'items.required' => 'Data rincian retur wajib diisi.',
                'items.*.qty_retur_layak.required' => 'Jumlah retur layak wajib diisi.',
                'items.*.qty_retur_layak.integer' => 'Jumlah retur layak harus berupa bilangan bulat.',
                'items.*.qty_retur_layak.min' => 'Jumlah retur layak tidak boleh negatif.',
                'items.*.qty_retur_rusak.required' => 'Jumlah retur rusak wajib diisi.',
                'items.*.qty_retur_rusak.integer' => 'Jumlah retur rusak harus berupa bilangan bulat.',
                'items.*.qty_retur_rusak.min' => 'Jumlah retur rusak tidak boleh negatif.',
            ]
        );

        DB::transaction(function () use ($transaksiTitip, $validated) {
            $transaksi = TransaksiTitip::with(['mitraToko', 'detailTitip.produk'])
                ->lockForUpdate()
                ->findOrFail($transaksiTitip->id);

            if ($transaksi->status_tagihan !== 'dititipkan') {
                throw ValidationException::withMessages([
                    'status' => 'Transaksi ini sudah berstatus lunas.',
                ]);
            }

            $mitra = $transaksi->mitraToko;
            $totalTagihan = 0;
            $totalKomisi = 0;
            $totalLaba = 0;

            foreach ($transaksi->detailTitip as $detail) {
                $inputItem = $validated['items'][$detail->id] ?? null;
                if ($inputItem === null) {
                    throw ValidationException::withMessages([
                        'items' => 'Data retur untuk produk ' . ($detail->produk->nama_produk ?? '') . ' tidak ditemukan.',
                    ]);
                }

                $returLayak = (int) $inputItem['qty_retur_layak'];
                $returRusak = (int) $inputItem['qty_retur_rusak'];

                if (($returLayak + $returRusak) > $detail->qty_titip) {
                    $namaProduk = $detail->produk->nama_produk ?? 'Produk';
                    throw ValidationException::withMessages([
                        "items.{$detail->id}.qty_retur_layak" => "Total retur ({$returLayak} layak + {$returRusak} rusak) untuk {$namaProduk} tidak boleh melebihi jumlah titip ({$detail->qty_titip}).",
                    ]);
                }

                $qtyLaku = $detail->qty_titip - ($returLayak + $returRusak);

                if ($mitra->tipe_komisi === 'selisih_harga') {
                    $subtotalTagihan = $qtyLaku * $detail->harga_titip_saat_titip;
                    $subtotalKomisi = $qtyLaku * ($detail->harga_jual_saat_titip - $detail->harga_titip_saat_titip);
                } else {
                    $omzetKotor = $qtyLaku * $detail->harga_jual_saat_titip;
                    $subtotalKomisi = (int) round($omzetKotor * ($mitra->nilai_komisi / 100));
                    $subtotalTagihan = $omzetKotor - $subtotalKomisi;
                }

                $modalTerjual = $qtyLaku * $detail->harga_modal_saat_titip;
                $kerugianRusak = $returRusak * $detail->harga_modal_saat_titip;
                $subtotalLaba = $subtotalTagihan - $modalTerjual - $kerugianRusak;

                $detail->update([
                    'qty_retur_layak' => $returLayak,
                    'qty_retur_rusak' => $returRusak,
                    'qty_laku' => $qtyLaku,
                    'subtotal_tagihan' => $subtotalTagihan,
                    'subtotal_komisi' => $subtotalKomisi,
                    'subtotal_laba' => $subtotalLaba,
                ]);

                if ($returLayak > 0) {
                    Produk::whereKey($detail->produk_id)->increment('stok_gudang', $returLayak);
                }

                $totalTagihan += $subtotalTagihan;
                $totalKomisi += $subtotalKomisi;
                $totalLaba += $subtotalLaba;
            }

            $transaksi->update([
                'total_tagihan_mitra' => $totalTagihan,
                'total_komisi_mitra' => $totalKomisi,
                'total_laba_bersih' => $totalLaba,
                'status_tagihan' => 'lunas',
                'tgl_lunas' => $validated['tgl_lunas'],
            ]);
        });

        return redirect()
            ->route('transaksi-titip.show', $transaksiTitip)
            ->with('success', "Penagihan dan rekap retur untuk transaksi {$transaksiTitip->kode_transaksi} berhasil disimpan.");
    }

    public function destroy(TransaksiTitip $transaksiTitip): RedirectResponse
    {
        if ($transaksiTitip->status_tagihan === 'lunas') {
            return redirect()
                ->route('transaksi-titip.index')
                ->with('error', 'Transaksi yang sudah lunas tidak dapat dihapus.');
        }

        DB::transaction(function () use ($transaksiTitip) {
            $transaksiTitip->load('detailTitip');

            foreach ($transaksiTitip->detailTitip as $detail) {
                Produk::whereKey($detail->produk_id)->increment('stok_gudang', $detail->qty_titip);
            }

            $transaksiTitip->delete();
        });

        return redirect()
            ->route('transaksi-titip.index')
            ->with('success', "Transaksi {$transaksiTitip->kode_transaksi} berhasil dihapus dan stok gudang telah dikembalikan.");
    }

    private function generateKodeTransaksi(string $tglTitip): string
    {
        $datePart = Carbon::parse($tglTitip)->format('Ymd');
        $prefix = "KSY-{$datePart}-";

        $lastKode = TransaksiTitip::where('kode_transaksi', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->orderByDesc('kode_transaksi')
            ->value('kode_transaksi');

        $nextNumber = 1;
        if ($lastKode) {
            $lastSeq = (int) substr($lastKode, strlen($prefix));
            $nextNumber = $lastSeq + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
