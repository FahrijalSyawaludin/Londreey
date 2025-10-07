<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->string('nama_pelanggan');
            $table->string('no_hp')->nullable();
            $table->text('alamat')->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->date('tanggal_transaksi')->nullable();
            $table->string('jenis_layanan')->nullable();
            $table->float('berat')->default(0);
            $table->integer('harga_perkg')->default(0);
            $table->integer('subtotal')->default(0);
            $table->integer('ongkir')->default(0);
            $table->string('status_pengerjaan')->default('Diproses');
            $table->string('status_pembayaran')->default('Belum Dibayar');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
