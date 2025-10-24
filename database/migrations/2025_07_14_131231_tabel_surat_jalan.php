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
        Schema::create('surat_jalan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_surat')->unique();
            $table->string('distribusi_code')->constrained('distribusi_code')->onDelete('cascade');
            $table->string('pengirim');
            $table->string('penerima');
            $table->enum('status', ['pending', 'dikirim', 'diterima'])->default('pending');
            $table->date('tanggal_pengiriman');
            $table->timestamps();

            //Relasi Tabel
            // $table->foreign('distribusi_stok')->references('id')->on('distribusi_stok')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
