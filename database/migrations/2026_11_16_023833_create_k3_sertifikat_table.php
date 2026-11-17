<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('k3_sertifikat', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                                   // nama sertifikat
            $table->string('jenis', 15);                              // perusahaan / karyawan / alat
            $table->string('pemilik')->nullable();                    // pemilik atau objek
            $table->string('nomor', 100)->nullable();                 // nomor sertifikat
            $table->string('penerbit')->nullable();                   // lembaga penerbit
            $table->date('tanggal_terbit')->nullable();
            $table->date('tanggal_kedaluwarsa')->nullable();          // kosong = tanpa masa berlaku
            $table->string('file')->nullable();                       // path berkas di penyimpanan privat
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index('tanggal_kedaluwarsa');
            $table->index('jenis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('k3_sertifikat');
    }
};