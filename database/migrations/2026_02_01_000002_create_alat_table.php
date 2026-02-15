<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat', function (Blueprint $table) {
            $table->uuid('Alat_Id')->primary();
            $table->uuid('Kategori_Id');
            $table->string('Nama_Alat');
            $table->string('Stok'); // Request says varchar
            $table->integer('Kondisi');
            $table->integer('Status');
            $table->timestamps();
            
            $table->foreign('Kategori_Id')->references('Kategori_Id')->on('kategori')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat');
    }
};
