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
        Schema::create('reseler', function (Blueprint $table) {
            $table->id();
            $table->string('Reseler_code');
            $table->string('product_code');
            $table->integer('jumlah');
            $table->decimal('harga_jual', 15, 2);
            $table->string('keterangan')->nullable();
            $table->uuid('user_id');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reseler');
    }
};
