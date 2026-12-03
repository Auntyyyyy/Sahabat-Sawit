<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\RecoveryCodes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    /** Panjang minimal password baru (sama dengan halaman Ganti Password). */
    protected int $minimal = 8;

    public function create(): View
    {
        return view('admin.auth.lupa-password', ['minimal' => $this->minimal]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);

        $request->validate([
            'username' => ['required', 'string'],
            'kode' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:' . $this->minimal, 'confirmed'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'kode.required' => 'Kode pemulihan wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => "Password baru minimal {$this->minimal} karakter.",
            'password_baru.confirmed' => 'Ulangi password baru belum sama.',
        ]);

        $username = (string) $request->input('username');
        $baru = (string) $request->input('password_baru');

        // Aturan password baru diperiksa SEBELUM kode, supaya pesannya tidak membocorkan apakah kode benar.
        foreach (array_filter([$username, 'sahabatsawit']) as $terlarang) {
            if (str_contains(strtolower($baru), strtolower($terlarang))) {
                return back()
                    ->withInput($request->only('username'))
                    ->withErrors(['password_baru' => 'Password baru tidak boleh memuat username atau nama perusahaan.']);
            }
        }

        // Satu pesan untuk semua kegagalan (username salah, kode salah, kode terpakai).
        $gagal = fn () => back()
            ->withInput($request->only('username'))
            ->withErrors(['kode' => 'Username atau kode pemulihan tidak valid.']);

        $kode = RecoveryCodes::normalisasi((string) $request->input('kode'));
        $user = User::where('username', $username)->first();

        if (! $user || strlen($kode) !== 10) {
            Hash::make($kode); // samakan waktu respons agar username yang ada tidak mudah ditebak
            return $gagal();
        }

        $cocok = null;
        $baris = DB::table('password_recovery_codes')
            ->where('user_id', $user->id)
            ->whereNull('used_at')
            ->get();

        foreach ($baris as $b) {
            if (Hash::check($kode, $b->code_hash)) {
                $cocok = $b;
                break;
            }
        }

        if (! $cocok) {
            return $gagal();
        }

        $berhasil = DB::transaction(function () use ($cocok, $user, $baru) {
            // Tandai terpakai hanya kalau belum terpakai (mencegah dipakai dua kali bersamaan).
            $dipakai = DB::table('password_recovery_codes')
                ->where('id', $cocok->id)
                ->whereNull('used_at')
                ->update(['used_at' => now(), 'updated_at' => now()]);

            if ($dipakai !== 1) {
                return false;
            }

            $user->password = Hash::make($baru);
            $user->must_change_password = false;
            $user->setRememberToken(Str::random(60));
            $user->save();

            return true;
        });

        if (! $berhasil) {
            return $gagal();
        }

        $sisa = RecoveryCodes::sisa($user->id);

        return redirect()->route('admin.login')->with(
            'status',
            "Password berhasil diganti. Silakan masuk dengan password baru. Sisa kode pemulihan: {$sisa}."
        );
    }
}