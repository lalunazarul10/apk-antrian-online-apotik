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
    Schema::create('antrians', function (Blueprint $table) {

        $table->id();

        // Nomor antrean
        $table->string('nomor_antrian');

        // Data pasien
        $table->string('nama_pasien');

        // Jenis pembelian
        // resep / tanpa_resep
        $table->enum(
            'jenis_pembelian',
            ['resep', 'tanpa_resep']
        );

        // Upload foto resep
        $table->string('foto_resep')
              ->nullable();

        // Nama obat
        $table->string('nama_obat')
              ->nullable();

        // Jumlah obat
        $table->integer('jumlah')
              ->nullable();

        // Keluhan pasien
        $table->text('keluhan')
              ->nullable();

        // Status antrean
        $table->enum(
            'status',
            [
                'Pending',
                'Diproses',
                'Selesai'
            ]
        )->default('Pending');

        $table->timestamps();

    });
}
};