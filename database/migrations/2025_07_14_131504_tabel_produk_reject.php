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
        //
        Schema::create('laporan_reject', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('produk_id')->constrained('produk');
            $table->string('product_code');
            $table->string('kode_toko')->constrained('toko');
            $table->string('nama_produk');
            $table->integer('jumlah_awal');
            $table->integer('jumlah_reject');
            $table->integer('jumlah_dlm_pengiriman');
            $table->string('status_reject');
            $table->string('alasan');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('laporan_reject');
    }
};
