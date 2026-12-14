<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_titip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_titip_id')->constrained('transaksi_titip')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->restrictOnDelete();
            $table->integer('harga_modal_saat_titip');
            $table->integer('harga_titip_saat_titip');
            $table->integer('harga_jual_saat_titip');
            $table->integer('qty_titip');
            $table->integer('qty_retur_layak')->default(0);
            $table->integer('qty_retur_rusak')->default(0);
            $table->integer('qty_laku')->default(0);
            $table->integer('subtotal_tagihan')->default(0);
            $table->integer('subtotal_komisi')->default(0);
            $table->integer('subtotal_laba')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_titip');
    }
};
