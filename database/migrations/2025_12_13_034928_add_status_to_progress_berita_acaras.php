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
        Schema::table('progress_berita_acaras', function (Blueprint $table) {
            //
            $table->enum('status', [
                'submitted',   // diajukan user
                'review',      // direview petugas
                'rejected',    // ditolak
                'approved',    // disetujui
                'signed',      // ditandatangani
                'final'        // selesai
            ]);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('progress_berita_acaras', function (Blueprint $table) {
            //
        });
    }
};
