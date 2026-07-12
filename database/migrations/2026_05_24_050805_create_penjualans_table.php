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
        Schema::create('penjualans', function (Blueprint $table) {

            $table->id();

            // Pasien
            $table->string('nama_pasien');

            // Total seluruh transaksi
            $table->integer('total_harga')->default(0);

            // Status pembayaran
            $table->enum('status_pembayaran', [
                'Belum Lunas',
                'Lunas'
            ])->default('Belum Lunas');

            // Nomor invoice
            $table->string('invoice')->unique();

            // Kasir (opsional)
            $table->string('kasir')->nullable();

            // Catatan
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};