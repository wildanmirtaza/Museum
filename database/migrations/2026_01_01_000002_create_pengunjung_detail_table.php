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
        Schema::create('pengunjung_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengunjung_id')->constrained('pengunjung')->onDelete('cascade');
            $table->enum('kategori', ['paud', 'sd', 'smp', 'sma', 'wna', 'umum', 'penelitian', 'gratis']);
            $table->string('institusi');
            $table->integer('jumlah');
            $table->timestamps();

            // Index untuk query cepat
            $table->index('kategori');
            $table->index('institusi');
            $table->index(['pengunjung_id', 'kategori']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengunjung_detail');
    }
};
