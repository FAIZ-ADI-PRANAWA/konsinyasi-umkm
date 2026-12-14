<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransaksiTitip extends Model
{
    use HasFactory;

    protected $table = 'transaksi_titip';

    protected $fillable = [
        'kode_transaksi',
        'mitra_toko_id',
        'tgl_titip',
        'tgl_jatuh_tempo',
        'status_tagihan',
        'tgl_lunas',
        'total_tagihan_mitra',
        'total_komisi_mitra',
        'total_laba_bersih',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_titip' => 'date',
            'tgl_jatuh_tempo' => 'date',
            'tgl_lunas' => 'date',
            'total_tagihan_mitra' => 'integer',
            'total_komisi_mitra' => 'integer',
            'total_laba_bersih' => 'integer',
        ];
    }

    public function mitraToko(): BelongsTo
    {
        return $this->belongsTo(MitraToko::class, 'mitra_toko_id');
    }

    public function detailTitip(): HasMany
    {
        return $this->hasMany(DetailTitip::class, 'transaksi_titip_id');
    }
}
