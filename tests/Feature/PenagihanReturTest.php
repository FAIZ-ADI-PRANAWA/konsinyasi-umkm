<?php

namespace Tests\Feature;

use App\Models\DetailTitip;
use App\Models\MitraToko;
use App\Models\Produk;
use App\Models\TransaksiTitip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenagihanReturTest extends TestCase
{
    use RefreshDatabase;

    public function test_proses_tagihan_selisih_harga_calculates_correctly_and_restores_only_layak_stock(): void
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

        // Stok awal 50, titip 20 -> sisa stok 30
        $produk = Produk::create([
            'kode_produk' => 'PRD-001',
            'nama_produk' => 'Keripik Singkong',
            'satuan' => 'Bungkus',
            'harga_modal' => 6000,
            'harga_titip' => 8500,
            'harga_jual' => 10000,
            'stok_gudang' => 30,
        ]);

        $transaksi = TransaksiTitip::create([
            'kode_transaksi' => 'KSY-20261214-001',
            'mitra_toko_id' => $mitra->id,
            'tgl_titip' => '2026-12-14',
            'tgl_jatuh_tempo' => '2026-12-21',
            'status_tagihan' => 'dititipkan',
        ]);

        $detail = DetailTitip::create([
            'transaksi_titip_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'harga_modal_saat_titip' => 6000,
            'harga_titip_saat_titip' => 8500,
            'harga_jual_saat_titip' => 10000,
            'qty_titip' => 20,
        ]);

        // Retur layak: 4, Retur rusak: 1 -> Laku: 15
        // Tagihan: 15 * 8500 = 127.500
        // Komisi: 15 * (10000 - 8500) = 22.500
        // Laba: 127.500 - (15 * 6000) - (1 * 6000) = 127.500 - 90.000 - 6.000 = 31.500
        $response = $this->actingAs($user)->post(route('transaksi-titip.proses-tagihan', $transaksi), [
            'tgl_lunas' => '2026-12-20',
            'items' => [
                $detail->id => [
                    'qty_retur_layak' => 4,
                    'qty_retur_rusak' => 1,
                ],
            ],
        ]);

        $response->assertRedirect(route('transaksi-titip.show', $transaksi));

        $this->assertDatabaseHas('detail_titip', [
            'id' => $detail->id,
            'qty_retur_layak' => 4,
            'qty_retur_rusak' => 1,
            'qty_laku' => 15,
            'subtotal_tagihan' => 127500,
            'subtotal_komisi' => 22500,
            'subtotal_laba' => 31500,
        ]);

        $this->assertDatabaseHas('transaksi_titip', [
            'id' => $transaksi->id,
            'status_tagihan' => 'lunas',
            'total_tagihan_mitra' => 127500,
            'total_komisi_mitra' => 22500,
            'total_laba_bersih' => 31500,
        ]);

        // Stok gudang: 30 + 4 (layak) = 34 (rusak tidak kembali)
        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'stok_gudang' => 34,
        ]);
    }

    public function test_proses_tagihan_persentase_calculates_correctly(): void
    {
        $user = User::factory()->create();
        $mitra = MitraToko::create([
            'nama_toko' => 'Toko Maju',
            'nama_pemilik' => 'Pak Budi',
            'alamat' => 'Jl. Ahmad Yani',
            'no_wa' => '6285678901234',
            'tipe_komisi' => 'persentase',
            'nilai_komisi' => 10,
            'status_aktif' => true,
        ]);

        $produk = Produk::create([
            'kode_produk' => 'PRD-002',
            'nama_produk' => 'Basreng',
            'satuan' => 'Bungkus',
            'harga_modal' => 7500,
            'harga_titip' => 10000,
            'harga_jual' => 12000,
            'stok_gudang' => 40,
        ]);

        $transaksi = TransaksiTitip::create([
            'kode_transaksi' => 'KSY-20261214-002',
            'mitra_toko_id' => $mitra->id,
            'tgl_titip' => '2026-12-14',
            'tgl_jatuh_tempo' => '2026-12-21',
            'status_tagihan' => 'dititipkan',
        ]);

        $detail = DetailTitip::create([
            'transaksi_titip_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'harga_modal_saat_titip' => 7500,
            'harga_titip_saat_titip' => 10000,
            'harga_jual_saat_titip' => 12000,
            'qty_titip' => 10,
        ]);

        // Retur layak: 2, Retur rusak: 0 -> Laku: 8
        // Omzet kotor: 8 * 12000 = 96.000
        // Komisi 10%: 9.600
        // Tagihan: 96.000 - 9.600 = 86.400
        // Laba: 86.400 - (8 * 7500) - 0 = 86.400 - 60.000 = 26.400
        $this->actingAs($user)->post(route('transaksi-titip.proses-tagihan', $transaksi), [
            'tgl_lunas' => '2026-12-20',
            'items' => [
                $detail->id => [
                    'qty_retur_layak' => 2,
                    'qty_retur_rusak' => 0,
                ],
            ],
        ])->assertRedirect(route('transaksi-titip.show', $transaksi));

        $this->assertDatabaseHas('detail_titip', [
            'id' => $detail->id,
            'qty_laku' => 8,
            'subtotal_tagihan' => 86400,
            'subtotal_komisi' => 9600,
            'subtotal_laba' => 26400,
        ]);

        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'stok_gudang' => 42,
        ]);
    }

    public function test_proses_tagihan_rejects_retur_exceeding_qty_titip(): void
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
            'nama_produk' => 'Keripik',
            'satuan' => 'Bungkus',
            'harga_modal' => 6000,
            'harga_titip' => 8500,
            'harga_jual' => 10000,
            'stok_gudang' => 30,
        ]);

        $transaksi = TransaksiTitip::create([
            'kode_transaksi' => 'KSY-20261214-003',
            'mitra_toko_id' => $mitra->id,
            'tgl_titip' => '2026-12-14',
            'tgl_jatuh_tempo' => '2026-12-21',
            'status_tagihan' => 'dititipkan',
        ]);

        $detail = DetailTitip::create([
            'transaksi_titip_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'harga_modal_saat_titip' => 6000,
            'harga_titip_saat_titip' => 8500,
            'harga_jual_saat_titip' => 10000,
            'qty_titip' => 10,
        ]);

        $response = $this->actingAs($user)->post(route('transaksi-titip.proses-tagihan', $transaksi), [
            'tgl_lunas' => '2026-12-20',
            'items' => [
                $detail->id => [
                    'qty_retur_layak' => 7,
                    'qty_retur_rusak' => 4,
                ],
            ],
        ]);

        $response->assertSessionHasErrors("items.{$detail->id}.qty_retur_layak");
        $this->assertDatabaseHas('transaksi_titip', [
            'id' => $transaksi->id,
            'status_tagihan' => 'dititipkan',
        ]);
        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'stok_gudang' => 30,
        ]);
    }
}
