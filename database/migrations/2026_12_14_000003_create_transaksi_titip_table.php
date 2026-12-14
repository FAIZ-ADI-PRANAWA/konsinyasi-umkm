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
        Schema::create('transaksi_titip', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->foreignId('mitra_toko_id')->constrained('mitra_toko')->restrictOnDelete();
            $table->date('tgl_titip');
            $table->date('tgl_jatuh_tempo');
            $table->enum('status_tagihan', ['dititipkan', 'lunas'])->default('dititipkan');
            $table->date('tgl_lunas')->nullable();
            $table->integer('total_tagihan_mitra')->default(0);
            $table->integer('total_komisi_mitra')->default(0);
            $table->integer('total_laba_bersih')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_titip');
    }
};
