<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel Statistik Performansi K3L: satu baris untuk satu bulan.
     * Berisi jam kerja (manhour) dan jumlah insiden menurut jenisnya.
     * Angka LTI FR dan LTI SR tidak disimpan, dihitung otomatis dari kolom-kolom ini.
     * Tidak memuat nama orang, hanya angka rekap.
     */
    public function up(): void
    {
        Schema::create('k3_statistik', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun');
            $table->unsignedTinyInteger('bulan');                          // 1 sampai 12
            $table->unsignedBigInteger('manhour')->default(0);             // total jam kerja pada bulan itu

            // Jumlah kejadian menurut jenis
            $table->unsignedInteger('fatality')->default(0);               // meninggal dunia
            $table->unsignedInteger('lost_time')->default(0);              // cedera dengan hari kerja hilang
            $table->unsignedInteger('restricted_work')->default(0);        // dibatasi pekerjaannya
            $table->unsignedInteger('medical_treatment')->default(0);      // perawatan medis
            $table->unsignedInteger('first_aid')->default(0);              // pertolongan pertama

            $table->unsignedInteger('hari_hilang')->default(0);            // total hari kerja yang hilang
            $table->unsignedInteger('kerusakan_properti')->default(0);     // jumlah kejadian kerusakan properti
            $table->unsignedInteger('insiden_lingkungan')->default(0);     // jumlah insiden lingkungan

            $table->text('catatan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // petugas pencatat
            $table->timestamps();

            // Satu bulan hanya boleh punya satu baris
            $table->unique(['tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('k3_statistik');
    }
};