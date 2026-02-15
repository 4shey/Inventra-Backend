<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->uuid('Pengembalian_Id')->primary();
            $table->uuid('Peminjaman_Id');
            $table->date('Tanggal_Dikembalikan');
            $table->integer('Kondisi_Kembali');
            $table->integer('Denda');
            $table->timestamps();

            $table->foreign('Peminjaman_Id')->references('Peminjaman_Id')->on('peminjaman')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
