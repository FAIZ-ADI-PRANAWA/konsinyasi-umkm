<?php

namespace Tests\Feature;

use App\Models\DetailTitip;
use App\Models\MitraToko;
use App\Models\Produk;
use App\Models\TransaksiTitip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelaporanNotifikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_pdf_nota_titip_dan_nota_lunas_berhasil_digenerate(): void
    {
        $user = User::factory()->create();
        $mitra = MitraToko::create([
            'nama_toko' => 'Warung Berkah',
            'nama_pemilik' => 'Ibu Siti',
            'alamat' => 'Jl. Merdeka',
            'no_wa' => '6281234567890',
            'tipe_komisi' => 'selisih_harga',
            'nilai_komisi' => 0,
            'status_aktif' => true,
        ]);

        $produk = Produk::create([
            'kode_produk' => 'PRD-001',
            'nama_produk' => 'Keripik Singkong',
            'satuan' => 'Bungkus',
            'harga_modal' => 6000,
            'harga_titip' => 8500,
            'harga_jual' => 10000,
            'stok_gudang' => 50,
        ]);

        $transaksi = TransaksiTitip::create([
            'kode_transaksi' => 'KSY-20261214-001',
            'mitra_toko_id' => $mitra->id,
            'tgl_titip' => '2026-12-14',
            'tgl_jatuh_tempo' => '2026-12-21',
            'status_tagihan' => 'dititipkan',
        ]);

        DetailTitip::create([
            'transaksi_titip_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'harga_modal_saat_titip' => 6000,
            'harga_titip_saat_titip' => 8500,
            'harga_jual_saat_titip' => 10000,
            'qty_titip' => 10,
        ]);

        // Status dititipkan -> Nota Penitipan PDF
        $pdfTitip = $this->actingAs($user)->get(route('transaksi-titip.pdf', $transaksi));
        $pdfTitip->assertOk();
        $pdfTitip->assertHeader('content-type', 'application/pdf');

        // Ubah ke lunas -> Nota Pelunasan PDF & tombol WA pada detail
        $transaksi->update([
            'status_tagihan' => 'lunas',
            'tgl_lunas' => '2026-12-20',
            'total_tagihan_mitra' => 85000,
            'total_komisi_mitra' => 15000,
            'total_laba_bersih' => 25000,
        ]);

        $pdfLunas = $this->actingAs($user)->get(route('transaksi-titip.pdf', $transaksi));
        $pdfLunas->assertOk();
        $pdfLunas->assertHeader('content-type', 'application/pdf');

        $this->actingAs($user)
            ->get(route('transaksi-titip.show', $transaksi))
            ->assertOk()
            ->assertSee('Kirim Rincian ke WhatsApp')
            ->assertSee('https://wa.me/6281234567890?text=');
    }

    public function test_dashboard_menampilkan_ringkasan_dan_pengingat_jatuh_tempo(): void
    {
        $user = User::factory()->create();
        $mitra = MitraToko::create([
            'nama_toko' => 'Toko Dekat Tempo',
            'nama_pemilik' => 'Pak Budi',
            'alamat' => 'Jl. Ahmad Yani',
            'no_wa' => '6285678901234',
            'tipe_komisi' => 'persentase',
            'nilai_komisi' => 10,
            'status_aktif' => true,
        ]);

        TransaksiTitip::create([
            'kode_transaksi' => 'KSY-20261210-001',
            'mitra_toko_id' => $mitra->id,
            'tgl_titip' => now()->subDays(6)->toDateString(),
            'tgl_jatuh_tempo' => now()->addDays(1)->toDateString(),
            'status_tagihan' => 'dititipkan',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('KSY-20261210-001')
            ->assertSee('Toko Dekat Tempo')
            ->assertSee('Kirim Pengingat WA');
    }

    public function test_laporan_konsinyasi_filter_dan_pdf_berfungsi(): void
    {
        $user = User::factory()->create();
        $mitra = MitraToko::create([
            'nama_toko' => 'Warung Berkah',
            'nama_pemilik' => 'Ibu Siti',
            'alamat' => 'Jl. Merdeka',
            'no_wa' => '6281234567890',
            'tipe_komisi' => 'selisih_harga',
            'nilai_komisi' => 0,
            'status_aktif' => true,
        ]);

        $produk = Produk::create([
            'kode_produk' => 'PRD-001',
            'nama_produk' => 'Keripik Singkong',
            'satuan' => 'Bungkus',
            'harga_modal' => 6000,
            'harga_titip' => 8500,
            'harga_jual' => 10000,
            'stok_gudang' => 50,
        ]);

        $transaksi = TransaksiTitip::create([
            'kode_transaksi' => 'KSY-20261214-001',
            'mitra_toko_id' => $mitra->id,
            'tgl_titip' => '2026-12-10',
            'tgl_jatuh_tempo' => '2026-12-17',
            'status_tagihan' => 'lunas',
            'tgl_lunas' => '2026-12-14',
            'total_tagihan_mitra' => 85000,
            'total_komisi_mitra' => 15000,
            'total_laba_bersih' => 19000,
        ]);

        DetailTitip::create([
            'transaksi_titip_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'harga_modal_saat_titip' => 6000,
            'harga_titip_saat_titip' => 8500,
            'harga_jual_saat_titip' => 10000,
            'qty_titip' => 11,
            'qty_retur_layak' => 0,
            'qty_retur_rusak' => 1,
            'qty_laku' => 10,
            'subtotal_tagihan' => 85000,
            'subtotal_komisi' => 15000,
            'subtotal_laba' => 19000,
        ]);

        $this->actingAs($user)
            ->get(route('laporan.index', [
                'tgl_awal' => '2026-12-01',
                'tgl_akhir' => '2026-12-31',
                'mitra_toko_id' => $mitra->id,
            ]))
            ->assertOk()
            ->assertSee('KSY-20261214-001')
            ->assertSee('85.000')
            ->assertSee('6.000')
            ->assertSee('19.000');

        $pdfLaporan = $this->actingAs($user)->get(route('laporan.pdf', [
            'tgl_awal' => '2026-12-01',
            'tgl_akhir' => '2026-12-31',
            'mitra_toko_id' => $mitra->id,
        ]));
        $pdfLaporan->assertOk();
        $pdfLaporan->assertHeader('content-type', 'application/pdf');
    }
}
