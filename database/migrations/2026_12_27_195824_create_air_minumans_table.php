<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('air_minumans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan');
            $table->string('varian_barang');
            $table->integer('harga_satuan');
            $table->integer('jumlah_beli');
            $table->integer('total_harga');
            $table->enum('status', ['belum', 'sudah'])->default('belum');
            $table->date('tanggal_list');
            $table->date('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('air_minumans');
    }
};
