<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'satuan',
        'harga_modal',
        'harga_titip',
        'harga_jual',
        'stok_gudang',
    ];

    protected function casts(): array
    {
        return [
            'harga_modal' => 'integer',
            'harga_titip' => 'integer',
            'harga_jual' => 'integer',
            'stok_gudang' => 'integer',
        ];
    }

    public function detailTitip(): HasMany
    {
        return $this->hasMany(DetailTitip::class, 'produk_id');
    }
}
