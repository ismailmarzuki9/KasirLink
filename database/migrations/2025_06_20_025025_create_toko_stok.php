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
        Schema::create('toko_stok', function (Blueprint $table) {
            $table->id();
            // $table->string('product_code_detail')->unique();
            $table->string('product_code');
            $table->string('kode_toko');
            $table->string('nama_toko');
            $table->string('name_produk');
            $table->integer('jumlah');
            $table->decimal('selling_price', 12, 2);
            $table->decimal('nominal_diskon', 12, 0)->nullable();
            $table->enum('status', ['pending', 'dikirim', 'diterima'])->default('pending');
            $table->unsignedBigInteger('id_distribusi');
            $table->timestamps(); // created_at & updated_at, tidak nullable
            $table->timestamp('last_update'); // custom kolom, tidak nullable

             // Relasi Tabel bnyk produk dari 1 gudang
            // $table->foreign('selling_price')->references('selling_price')->on('produk')->onDelete('cascade');
            // $table->foreign('kode_toko')->references('kode_toko')->on('toko')->onDelete('cascade');
            $table->foreign('id_distribusi')->references('id')->on('distribusi_stok')->OnDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('toko_stok');
    }
};
