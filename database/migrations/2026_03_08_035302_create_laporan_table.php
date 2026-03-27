<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('laporan', function (Blueprint $table) {

        $table->id();
        $table->string('nama');
        $table->string('email');
        $table->string('departemen');
        $table->string('lokasi');
        $table->string('kerusakan');
        $table->text('deskripsi');
        $table->string('bukti')->nullable();

        $table->enum('status',['pending','diproses','selesai'])->default('pending');

        $table->timestamps();

    });
}
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};