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
        // Schema::create('detail_transaksi', function (Blueprint $table) {
        //     $table->string('id')->primary();
        //     // $table->bigIncrements('id_transaksi');
        //     $table->string('transaksi_id')->unique();
        //     $table->unsignedBigInteger('produk_id');
        //     $table->string('kode_toko');
        //     $table->integer('jumlah');
        //     $table->decimal('harga', 15, 2);
        //     $table->decimal('total_harga');
        //     $table->timestamp('tanggal')->useCurrent();
        //     // $table->enum('tipe', ['masuk', 'keluar']); // stok masuk atau keluar
        //     $table->timestamps();

        //     // Relasi ke tabel produk (opsional, jika produk_id adalah foreign key)
        //     $table->foreign('produk_id')->references('id')->on('produk')->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('detail_transaksi');
    }
};
