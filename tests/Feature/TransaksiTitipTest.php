<?php

namespace Tests\Feature;

use App\Models\MitraToko;
use App\Models\Produk;
use App\Models\TransaksiTitip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaksiTitipTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_creates_transaksi_with_snapshot_and_decrements_stock(): void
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

        $response = $this->actingAs($user)->post(route('transaksi-titip.store'), [
            'mitra_toko_id' => $mitra->id,
            'tgl_titip' => '2026-12-14',
            'tgl_jatuh_tempo' => '2026-12-21',
            'catatan' => 'Titipan perdana',
            'items' => [
                ['produk_id' => $produk->id, 'qty_titip' => 15],
            ],
        ]);

        $transaksi = TransaksiTitip::firstOrFail();
        $response->assertRedirect(route('transaksi-titip.show', $transaksi));

        $this->assertEquals('KSY-20261214-001', $transaksi->kode_transaksi);
        $this->assertEquals('dititipkan', $transaksi->status_tagihan);

        $this->assertDatabaseHas('detail_titip', [
            'transaksi_titip_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'harga_modal_saat_titip' => 6000,
            'harga_titip_saat_titip' => 8500,
            'harga_jual_saat_titip' => 10000,
            'qty_titip' => 15,
        ]);

        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'stok_gudang' => 35,
        ]);

        // Pastikan halaman detail bisa dibuka
        $this->actingAs($user)
            ->get(route('transaksi-titip.show', $transaksi))
            ->assertOk()
            ->assertSee('KSY-20261214-001')
            ->assertSee('Keripik Singkong');
    }

    public function test_store_rejects_qty_exceeding_stock_without_changing_stock(): void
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
            'nama_produk' => 'Basreng Pedas',
            'satuan' => 'Bungkus',
            'harga_modal' => 7500,
            'harga_titip' => 10000,
            'harga_jual' => 12000,
            'stok_gudang' => 10,
        ]);

        $response = $this->actingAs($user)->post(route('transaksi-titip.store'), [
            'mitra_toko_id' => $mitra->id,
            'tgl_titip' => '2026-12-14',
            'tgl_jatuh_tempo' => '2026-12-21',
            'items' => [
                ['produk_id' => $produk->id, 'qty_titip' => 12],
            ],
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertDatabaseCount('transaksi_titip', 0);
        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'stok_gudang' => 10,
        ]);
    }

    public function test_destroy_unpaid_transaksi_restores_stock(): void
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

        $this->actingAs($user)->post(route('transaksi-titip.store'), [
            'mitra_toko_id' => $mitra->id,
            'tgl_titip' => '2026-12-14',
            'tgl_jatuh_tempo' => '2026-12-21',
            'items' => [
                ['produk_id' => $produk->id, 'qty_titip' => 20],
            ],
        ]);

        $transaksi = TransaksiTitip::firstOrFail();

        $deleteResponse = $this->actingAs($user)->delete(route('transaksi-titip.destroy', $transaksi));
        $deleteResponse->assertRedirect(route('transaksi-titip.index'));

        $this->assertDatabaseCount('transaksi_titip', 0);
        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'stok_gudang' => 50,
        ]);
    }
}
