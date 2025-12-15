<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('berita_acara', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_berita_acara');
            $table->string('nomor_kontrak');
            $table->string('nama_pekerjaan');
            $table->integer('nominal_pembayaran');
            $table->text('keterangan');
            $table->text('tanggal_penyelesaian');
            $table->enum('status', ['draft', 'review', 'approved', 'signed', 'final']);
            $table->foreignId('created_by')->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita_acara');
    }
};
