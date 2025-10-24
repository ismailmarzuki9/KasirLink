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
        Schema::create('distribusi_stok', function (Blueprint $table) {
            $table->id();
            $table->string('distribusi_code');
            // $table->string('product_code_detail');
            $table->string('product_code');
            $table->string('asal_distribusi'); // ID dari gudang_stok atau toko_stok
            $table->enum('asal_tipe', ['gudang', 'toko']); // Tipe asal: gudang_stok atau toko_stok
            $table->string('nama_toko');
            $table->string('kode_toko');
            $table->integer('jumlah_produk');
            $table->dateTime('tggl_distribusi');
            $table->enum('status', ['pending', 'dikirim', 'diterima'])->default('pending');
            $table->String('deskripsi')->nullable();
            $table->timestamps(); // created_at & updated_at, tidak nullable
            $table->timestamp('last_update'); // custom kolom, tidak nullable

             // Relasi Tabel bnyk produk dari 1 gudang
            // $table->foreign('product_code_detail')->references('product_code_detail')->on('produk')->onDelete('cascade');
            // $table->foreign('ke_toko_id')->references('id')->on('toko')->onDelete('cascade');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribusi__stok');
    }
};
