<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Langkah 1 — hanya MENAMBAH kolom yang BELUM ada; data dan akun yang sudah ada tidak berubah.
     *
     * is_active            : akun bisa dimatikan tanpa dihapus (default true).
     * must_change_password : bila true, pengguna wajib mengganti password saat masuk (default false).
     *
     * Tiap kolom dicek dulu (hasColumn), sehingga migration tidak gagal bila salah satunya sudah ada.
     * Kolom ini baru disimpan saja; pengecekannya dipasang di langkah-langkah berikutnya.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
            if (! Schema::hasColumn('users', 'must_change_password')) {
                $table->boolean('must_change_password')->default(false)->after('is_active');
            }
        });
    }

    /**
     * Rollback hanya menghapus must_change_password. Kolom is_active sengaja dibiarkan,
     * karena bisa jadi sudah ada sebelum migration ini dan berisi data yang tidak boleh hilang.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'must_change_password')) {
                $table->dropColumn('must_change_password');
            }
        });
    }
};