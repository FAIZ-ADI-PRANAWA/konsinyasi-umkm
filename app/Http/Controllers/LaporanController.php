<?php

namespace App\Http\Controllers;

use App\Models\MitraToko;
use App\Models\TransaksiTitip;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildLaporanData($request);
        $mitraList = MitraToko::orderBy('nama_toko')->get();

        return view('laporan.index', array_merge($data, [
            'mitraList' => $mitraList,
        ]));
    }

    public function cetakPdf(Request $request): Response
    {
        $data = $this->buildLaporanData($request);
        $selectedMitra = $data['mitraTokoId']
            ? MitraToko::find($data['mitraTokoId'])
            : null;

        $pdf = Pdf::loadView('laporan.pdf', array_merge($data, [
            'selectedMitra' => $selectedMitra,
        ]));

        return $pdf->stream("Laporan-Konsinyasi-{$data['tglAwal']}-sd-{$data['tglAkhir']}.pdf");
    }

    private function buildLaporanData(Request $request): array
    {
        $tglAwal = $request->query('tgl_awal', now()->startOfMonth()->format('Y-m-d'));
        $tglAkhir = $request->query('tgl_akhir', now()->format('Y-m-d'));
        $mitraTokoId = $request->query('mitra_toko_id');

        $transaksi = TransaksiTitip::with(['mitraToko', 'detailTitip'])
            ->where('status_tagihan', 'lunas')
            ->whereDate('tgl_lunas', '>=', $tglAwal)
            ->whereDate('tgl_lunas', '<=', $tglAkhir)
            ->when(! empty($mitraTokoId), function ($query) use ($mitraTokoId) {
                $query->where('mitra_toko_id', $mitraTokoId);
            })
            ->orderBy('tgl_lunas')
            ->orderBy('id')
            ->get()
            ->map(function (TransaksiTitip $item) {
                $item->kerugian_rusak = $item->detailTitip->sum(function ($detail) {
                    return $detail->qty_retur_rusak * $detail->harga_modal_saat_titip;
                });

                return $item;
            });

        $totalSetoran = (int) $transaksi->sum('total_tagihan_mitra');
        $totalKerugianRusak = (int) $transaksi->sum('kerugian_rusak');
        $totalLabaBersih = (int) $transaksi->sum('total_laba_bersih');

        return compact(
            'tglAwal',
            'tglAkhir',
            'mitraTokoId',
            'transaksi',
            'totalSetoran',
            'totalKerugianRusak',
            'totalLabaBersih'
        );
    }
}
