<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->uuid('Peminjaman_Id')->primary();
            $table->uuid('User_Id');
            $table->uuid('Petugas_Id')->nullable();
            $table->date('Tanggal_Pinjam');
            $table->date('Tanggal_Kembali');
            $table->integer('Status');
            $table->timestamps();

            $table->foreign('User_Id')->references('User_Id')->on('users')->onDelete('cascade');
            $table->foreign('Petugas_Id')->references('User_Id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
