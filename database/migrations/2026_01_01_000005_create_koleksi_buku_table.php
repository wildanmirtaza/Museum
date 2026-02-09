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
        Schema::create('koleksi_buku', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255);
            $table->string('penulis', 100);
            $table->string('penerbit', 100);
            $table->year('tahun_terbit');
            $table->string('isbn', 20)->nullable();
            $table->string('kategori', 50);
            $table->integer('jumlah_halaman')->nullable();
            $table->text('deskripsi')->nullable();
            $table->integer('stok')->default(1);
            $table->enum('kondisi', ['Baik', 'Cukup', 'Rusak'])->default('Baik');
            $table->timestamps();

            // Index untuk query cepat
            $table->index('judul');
            $table->index('penulis');
            $table->index('kategori');
            $table->index('isbn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('koleksi_buku');
    }
};
