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
        Schema::create('pengunjung', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->integer('paud')->default(0);
            $table->integer('sd')->default(0);
            $table->integer('smp')->default(0);
            $table->integer('sma')->default(0);
            $table->integer('wna')->default(0);
            $table->integer('umum')->default(0);
            $table->integer('penelitian')->default(0);
            $table->integer('gratis')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            // Index untuk query cepat berdasarkan tanggal
            $table->index('tanggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengunjung');
    }
};
