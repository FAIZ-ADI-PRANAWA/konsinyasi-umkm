<?php

namespace Tests\Feature;

use App\Models\MitraToko;
use App\Models\Produk;
use App\Models\TransaksiTitip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_mitra_toko_normalizes_whatsapp_and_handles_commission(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('mitra-toko.store'), [
            'nama_toko' => 'Warung Uji',
            'nama_pemilik' => 'Pak Joko',
            'alamat' => 'Jl. Sudirman No. 1',
            'no_wa' => '0812-3456-7890',
            'tipe_komisi' => 'selisih_harga',
            'nilai_komisi' => 15,
            'status_aktif' => '1',
        ]);

        $response->assertRedirect(route('mitra-toko.index'));
        $this->assertDatabaseHas('mitra_toko', [
            'nama_toko' => 'Warung Uji',
            'no_wa' => '6281234567890',
            'tipe_komisi' => 'selisih_harga',
            'nilai_komisi' => 0,
            'status_aktif' => true,
        ]);
    }

    public function test_mitra_toko_cannot_be_deleted_when_has_transactions(): void
    {
        $user = User::factory()->create();
        $mitra = MitraToko::create([
            'nama_toko' => 'Toko Terkait',
            'nama_pemilik' => 'Ani',
            'alamat' => 'Jl. Melati',
            'no_wa' => '628111111111',
            'tipe_komisi' => 'persentase',
            'nilai_komisi' => 10,
            'status_aktif' => true,
        ]);

        TransaksiTitip::create([
            'kode_transaksi' => 'KSY-20261214-001',
            'mitra_toko_id' => $mitra->id,
            'tgl_titip' => '2026-12-14',
            'tgl_jatuh_tempo' => '2026-12-21',
            'status_tagihan' => 'dititipkan',
        ]);

        $response = $this->actingAs($user)->delete(route('mitra-toko.destroy', $mitra));

        $response->assertRedirect(route('mitra-toko.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('mitra_toko', ['id' => $mitra->id]);
    }

    public function test_produk_validates_price_hierarchy_and_quick_stock_addition(): void
    {
        $user = User::factory()->create();

        $invalidResponse = $this->actingAs($user)->post(route('produk.store'), [
            'kode_produk' => 'PRD-999',
            'nama_produk' => 'Snack Uji',
            'satuan' => 'Pcs',
            'harga_modal' => 5000,
            'harga_titip' => 5000, // harus > harga_modal
            'harga_jual' => 4500,  // harus >= harga_titip
            'stok_gudang' => 5,
        ]);

        $invalidResponse->assertSessionHasErrors(['harga_titip', 'harga_jual']);

        $validResponse = $this->actingAs($user)->post(route('produk.store'), [
            'kode_produk' => 'PRD-999',
            'nama_produk' => 'Snack Uji',
            'satuan' => 'Pcs',
            'harga_modal' => 5000,
            'harga_titip' => 7000,
            'harga_jual' => 9000,
            'stok_gudang' => 5,
        ]);

        $validResponse->assertRedirect(route('produk.index'));
        $produk = Produk::where('kode_produk', 'PRD-999')->firstOrFail();

        $stockResponse = $this->actingAs($user)->post(route('produk.tambah-stok', $produk), [
            'jumlah_tambah' => 20,
        ]);

        $stockResponse->assertRedirect(route('produk.index'));
        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'stok_gudang' => 25,
        ]);
    }
}
