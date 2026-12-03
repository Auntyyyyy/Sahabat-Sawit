<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Kode pemulihan sekali pakai untuk akun dashboard.
 * Kode asli hanya ada di layar satu kali; yang tersimpan di database hanya hash-nya.
 */
class RecoveryCodes
{
    /** Jumlah kode per akun. */
    public const JUMLAH = 8;

    /** Huruf/angka tanpa karakter yang mudah tertukar (0/O, 1/I/L). */
    protected const ALFABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    /**
     * Buat satu set kode baru untuk akun ini. Kode lama (terpakai maupun belum) dihapus.
     *
     * @return array<int, string> kode dalam format XXXXX-XXXXX, untuk ditampilkan sekali
     */
    public static function generate(User $user): array
    {
        $tampil = [];
        $baris = [];
        $sekarang = now();
        $batas = strlen(self::ALFABET) - 1;

        for ($i = 0; $i < self::JUMLAH; $i++) {
            $mentah = '';
            for ($j = 0; $j < 10; $j++) {
                $mentah .= self::ALFABET[random_int(0, $batas)];
            }

            $tampil[] = substr($mentah, 0, 5) . '-' . substr($mentah, 5);
            $baris[] = [
                'user_id' => $user->id,
                'code_hash' => Hash::make($mentah),
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ];
        }

        DB::transaction(function () use ($user, $baris) {
            DB::table('password_recovery_codes')->where('user_id', $user->id)->delete();
            DB::table('password_recovery_codes')->insert($baris);
        });

        return $tampil;
    }

    /** Samakan format isian pengguna: buang tanda hubung/spasi, jadikan huruf besar. */
    public static function normalisasi(string $input): string
    {
        return strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', $input));
    }

    /** Jumlah kode yang belum terpakai. */
    public static function sisa(int $userId): int
    {
        return DB::table('password_recovery_codes')
            ->where('user_id', $userId)
            ->whereNull('used_at')
            ->count();
    }
}