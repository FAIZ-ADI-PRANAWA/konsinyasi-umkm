<?php

namespace App\Http\Controllers;

use App\Models\MitraToko;
use App\Models\Produk;
use App\Models\TransaksiTitip;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $jumlahMitraAktif = MitraToko::where('status_aktif', true)->count();
        $totalJenisProduk = Produk::count();
        $transaksiBelumLunas = TransaksiTitip::where('status_tagihan', 'dititipkan')->count();
        $labaBersihBulanIni = (int) TransaksiTitip::where('status_tagihan', 'lunas')
            ->whereYear('tgl_lunas', now()->year)
            ->whereMonth('tgl_lunas', now()->month)
            ->sum('total_laba_bersih');

        $batasJatuhTempo = now()->addDays(3)->toDateString();

        $pengingatJatuhTempo = TransaksiTitip::with('mitraToko')
            ->where('status_tagihan', 'dititipkan')
            ->whereDate('tgl_jatuh_tempo', '<=', $batasJatuhTempo)
            ->orderBy('tgl_jatuh_tempo')
            ->get();

        return view('dashboard', compact(
            'jumlahMitraAktif',
            'totalJenisProduk',
            'transaksiBelumLunas',
            'labaBersihBulanIni',
            'pengingatJatuhTempo'
        ));
    }
}
