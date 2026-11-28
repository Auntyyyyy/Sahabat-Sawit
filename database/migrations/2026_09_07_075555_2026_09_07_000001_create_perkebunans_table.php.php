<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perkebunans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->string('slug')->unique();
            $table->enum('tipe', ['mitra', 'pribadi']);
            $table->string('alamat');
            $table->string('gambar_peta')->nullable()->comment('gambar peta lokasi dari perusahaan');
            $table->decimal('luas_lahan', 10, 2)->nullable()->comment('dalam hektar');
            $table->string('nama_mitra')->nullable()->comment('diisi jika tipe = mitra');
            $table->text('deskripsi')->nullable();
            $table->string('gambar_utama')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perkebunans');
    }
};