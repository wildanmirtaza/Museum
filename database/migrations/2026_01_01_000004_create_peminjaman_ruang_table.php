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
        Schema::create('peminjaman_ruang', function (Blueprint $table) {
            $table->id();
            $table->string('nama_peminjam', 100);
            $table->date('tanggal_pinjam');
            $table->text('dasar_peminjaman');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            // Index untuk query cepat
            $table->index('tanggal_pinjam');
            $table->index('nama_peminjam');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman_ruang');
    }
};
