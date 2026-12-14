<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTitip extends Model
{
    use HasFactory;

    protected $table = 'detail_titip';

    protected $fillable = [
        'transaksi_titip_id',
        'produk_id',
        'harga_modal_saat_titip',
        'harga_titip_saat_titip',
        'harga_jual_saat_titip',
        'qty_titip',
        'qty_retur_layak',
        'qty_retur_rusak',
        'qty_laku',
        'subtotal_tagihan',
        'subtotal_komisi',
        'subtotal_laba',
    ];

    protected function casts(): array
    {
        return [
            'harga_modal_saat_titip' => 'integer',
            'harga_titip_saat_titip' => 'integer',
            'harga_jual_saat_titip' => 'integer',
            'qty_titip' => 'integer',
            'qty_retur_layak' => 'integer',
            'qty_retur_rusak' => 'integer',
            'qty_laku' => 'integer',
            'subtotal_tagihan' => 'integer',
            'subtotal_komisi' => 'integer',
            'subtotal_laba' => 'integer',
        ];
    }

    public function transaksiTitip(): BelongsTo
    {
        return $this->belongsTo(TransaksiTitip::class, 'transaksi_titip_id');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
