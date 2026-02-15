<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktifitas', function (Blueprint $table) {
            $table->uuid('Log_Id')->primary();
            $table->uuid('User_Id');
            $table->string('Aktifitas'); // Fixed: Changed from date to string to match "Login" text
            $table->integer('Waktu'); // Request: "Waktu -> tipe int"

            $table->foreign('User_Id')->references('User_Id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktifitas');
    }
};
