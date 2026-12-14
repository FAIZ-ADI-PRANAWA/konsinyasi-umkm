<?php

namespace Database\Seeders;

use App\Models\MitraToko;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin UMKM',
            'email' => 'admin@umkm.test',
            'password' => Hash::make('password'),
        ]);

        MitraToko::insert([
            [
                'nama_toko' => 'Warung Berkah',
                'nama_pemilik' => 'Ibu Siti',
                'alamat' => 'Jl. Merdeka No. 12, Kel. Sukamaju',
                'no_wa' => '6281234567890',
                'tipe_komisi' => 'selisih_harga',
                'nilai_komisi' => 0,
                'status_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_toko' => 'Toko Maju Jaya',
                'nama_pemilik' => 'Pak Budi',
                'alamat' => 'Jl. Ahmad Yani No. 45, Kec. Tengah',
                'no_wa' => '6285678901234',
                'tipe_komisi' => 'persentase',
                'nilai_komisi' => 10,
                'status_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_toko' => 'Minimarket Sejahtera',
                'nama_pemilik' => 'Mbak Rina',
                'alamat' => 'Jl. Diponegoro No. 88, Perumahan Indah',
                'no_wa' => '6287712345678',
                'tipe_komisi' => 'persentase',
                'nilai_komisi' => 15,
                'status_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Produk::insert([
            [
                'kode_produk' => 'PRD-001',
                'nama_produk' => 'Keripik Singkong Balado',
                'satuan' => 'Bungkus',
                'harga_modal' => 6000,
                'harga_titip' => 8500,
                'harga_jual' => 10000,
                'stok_gudang' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_produk' => 'PRD-002',
                'nama_produk' => 'Basreng Pedas Daun Jeruk',
                'satuan' => 'Bungkus',
                'harga_modal' => 7500,
                'harga_titip' => 10000,
                'harga_jual' => 12000,
                'stok_gudang' => 80,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_produk' => 'PRD-003',
                'nama_produk' => 'Makaroni Bantet Gurih',
                'satuan' => 'Pcs',
                'harga_modal' => 4000,
                'harga_titip' => 6000,
                'harga_jual' => 7500,
                'stok_gudang' => 120,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_produk' => 'PRD-004',
                'nama_produk' => 'Kue Semprit Susu',
                'satuan' => 'Toples',
                'harga_modal' => 18000,
                'harga_titip' => 25000,
                'harga_jual' => 30000,
                'stok_gudang' => 40,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
