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
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('product_code_detail')->unique();
            $table->string('product_code');
            $table->string('name_produk');
            $table->string('nama_gudang');
            $table->string('asal_pembelian');
            $table->text('description')->nullable();
            // $table->foreignId('kategory_id')->constrained()->onDelete('cascade');
            $table->string('size');
            $table->string('color');
            $table->decimal('cost_price', 12, 2);
            $table->decimal('selling_price', 12, 2);
            $table->integer('stock_all')->default(0);
            $table->date('expired_date')->nullable();
            $table->string('gambar_direc')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
         Schema::dropIfExists('produk');
    }
};
