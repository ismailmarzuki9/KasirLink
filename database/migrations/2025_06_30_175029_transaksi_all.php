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
         Schema::create('transaksi_all', function (Blueprint $table) {
            $table->id();
            $table->string('id_trxall');
            $table->string('toko_id')->nullable();
            $table->uuid('user_id');
            // $table->string('kode_transaksi')->unique();
            $table->string('kode_transaksi')->unique();
            $table->string('product_code');
            $table->integer('jumlah');
            $table->string('type_pembayaran');
            $table->decimal('total_harga', 15, 2);
            $table->timestamp('tanggal')->useCurrent();
            // $table->enum('tipe', ['masuk', 'keluar']); // stok masuk atau keluar
            $table->timestamps();

            // Relasi ke tabel produk (opsional, jika produk_id adalah foreign key)
            // $table->foreign('produk_id')->references('id')->on('produk')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('toko_id')->references('kode_toko')->on('toko')->onDelete('cascade');
            $table->foreign('kode_transaksi')->references('kode_transaksi')->on('Transaksi')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
         Schema::dropIfExists('Transaksi_All');
    }
};
