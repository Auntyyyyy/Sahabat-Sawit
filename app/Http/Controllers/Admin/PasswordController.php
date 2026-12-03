<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\RecoveryCodes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordController extends Controller
{
    /** Panjang minimal password baru. */
    protected int $minimal = 8;

    public function edit(Request $request): View
    {
        return view('admin.auth.ganti-password', [
            'wajib' => (bool) $request->user()->must_change_password,
            'minimal' => $this->minimal,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'password_lama' => ['required'],
            'password_baru' => ['required', 'string', 'min:' . $this->minimal, 'confirmed'],
        ], [
            'password_lama.required' => 'Password saat ini wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => "Password baru minimal {$this->minimal} karakter.",
            'password_baru.confirmed' => 'Ulangi password baru belum sama.',
        ]);

        $baru = (string) $request->input('password_baru');

        if (! Hash::check((string) $request->input('password_lama'), $user->password)) {
            throw ValidationException::withMessages([
                'password_lama' => 'Password saat ini salah.',
            ]);
        }

        if (Hash::check($baru, $user->password)) {
            throw ValidationException::withMessages([
                'password_baru' => 'Password baru tidak boleh sama dengan password saat ini.',
            ]);
        }

        // Tidak boleh memuat username atau nama perusahaan (mudah ditebak).
        foreach (array_filter([$user->username, 'sahabatsawit']) as $terlarang) {
            if (str_contains(strtolower($baru), strtolower($terlarang))) {
                throw ValidationException::withMessages([
                    'password_baru' => 'Password baru tidak boleh memuat username atau nama perusahaan.',
                ]);
            }
        }

        // Ganti password pertama (wajib) = saat kode pemulihan dibuat.
        $penggantianPertama = (bool) $user->must_change_password;

        $user->password = Hash::make($baru);
        $user->must_change_password = false;
        $user->setRememberToken(Str::random(60));
        $user->save();

        $request->session()->regenerate();

        if ($penggantianPertama) {
            $request->session()->flash('kode_pemulihan', RecoveryCodes::generate($user));

            return redirect()->route('admin.password.codes');
        }

        // Halaman login akan meneruskan ke dashboard sesuai peran akun.
        return redirect()->route('admin.login');
    }

    /**
     * Tampilkan kode pemulihan SEKALI. Setelah halaman ini dimuat, kode hilang dari sesi.
     */
    public function codes(Request $request): View|RedirectResponse
    {
        $kode = $request->session()->pull('kode_pemulihan');

        if (empty($kode)) {
            return redirect()->route('admin.login');
        }

        return view('admin.auth.kode-pemulihan', ['kode' => $kode]);
    }
}