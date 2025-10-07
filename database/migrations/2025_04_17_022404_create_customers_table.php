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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('entry_date');
            $table->json('laundry_items')->nullable(); // simpan item dan jumlah dalam bentuk array
            $table->string('service_type'); // Express / Reguler / Kilat
            $table->float('weight');
            $table->integer('total_price'); // ganti dari $table->integer('price');
            $table->enum('status', ['Diproses', 'Selesai', 'Antar', 'Selesai Diantar', 'Selesai Diambil'])->default('Diproses');
            $table->unsignedBigInteger('pegawai_id')->nullable();
            $table->timestamps();
            $table->string('address')->nullable();
            $table->string('phone_number')->nullable();
            $table->boolean('pickup')->default(false);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
