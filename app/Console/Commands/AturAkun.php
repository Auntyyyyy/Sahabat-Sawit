<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AturAkun extends Command
{
    protected $signature = 'akun:atur {id : ID akun di tabel users} {username : username baru}';

    protected $description = 'Ubah username dan password satu akun dashboard';

    public function handle(): int
    {
        $user = User::find($this->argument('id'));

        if (! $user) {
            $this->error('Akun tidak ditemukan.');
            return self::FAILURE;
        }

        $username = strtolower(trim($this->argument('username')));

        if (User::where('username', $username)->where('id', '!=', $user->id)->exists()) {
            $this->error('Username sudah dipakai akun lain.');
            return self::FAILURE;
        }

        $password = $this->secret('Password baru (tidak tampil saat diketik)');
        $konfirmasi = $this->secret('Ulangi password');

        if ($password !== $konfirmasi) {
            $this->error('Kedua password tidak sama. Tidak ada yang diubah.');
            return self::FAILURE;
        }

        if (strlen((string) $password) < 6) {
            $this->error('Password minimal 6 karakter. Tidak ada yang diubah.');
            return self::FAILURE;
        }

        $user->username = $username;
        $user->password = Hash::make($password);
        $user->must_change_password = true;
        $user->setRememberToken(Str::random(60));
        $user->save();
        DB::table('password_recovery_codes')->where('user_id', $user->id)->delete();

        $this->info("Akun ID {$user->id} (peran: {$user->role}) sekarang memakai username: {$username}");

        return self::SUCCESS;
    }
}