<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MitraToko extends Model
{
    use HasFactory;

    protected $table = 'mitra_toko';

    protected $fillable = [
        'nama_toko',
        'nama_pemilik',
        'alamat',
        'no_wa',
        'tipe_komisi',
        'nilai_komisi',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'nilai_komisi' => 'float',
            'status_aktif' => 'boolean',
        ];
    }

    public function transaksiTitip(): HasMany
    {
        return $this->hasMany(TransaksiTitip::class, 'mitra_toko_id');
    }
}
