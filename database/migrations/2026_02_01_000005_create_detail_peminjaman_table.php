<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->uuid('Detail_Id')->primary();
            $table->uuid('Peminjaman_Id');
            $table->uuid('Alat_Id');
            $table->string('Jumlah'); // Request says Varchar

            $table->foreign('Peminjaman_Id')->references('Peminjaman_Id')->on('peminjaman')->onDelete('cascade');
            $table->foreign('Alat_Id')->references('Alat_Id')->on('alat')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_peminjaman');
    }
};
