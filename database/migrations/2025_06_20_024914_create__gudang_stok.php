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
        Schema::create('gudang_stok', function (Blueprint $table) {
            $table->id();
            $table->string('nama_gudang');
            $table->string('alamat');
            // $table->string('product_code_detail')->nullable()->unique();
            $table->string('product_code')->nullable();
            $table->integer('jumlah_g')->nullable();
            $table->integer('jumlah_dalam_pending')->default(0);
            $table->timestamps(); // created_at & updated_at, tidak nullable

            // Relasi Tabel bnyk produk dari 1 gudang
            // $table->foreign('product_code_detail')->references('product_code_detail')->on('produk')->onDelete('cascade');
            // $table->foreign('product_code')->references('product_code')->on('produk')->onDelete('cascade');
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gudang_stok');
    }
};
