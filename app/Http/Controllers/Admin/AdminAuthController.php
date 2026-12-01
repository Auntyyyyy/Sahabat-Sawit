<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    /**
     * Role yang diizinkan mengakses panel ini.
     * 'k3' untuk dashboard K3 (Keselamatan & Kesehatan Kerja).
     * 'personalia' untuk dashboard Personalia.
     */
    protected array $allowedRoles = ['admin', 'general_officer', 'hr', 'k3', 'personalia'];

    /**
     * Kalau sudah login, jangan tampilkan form login lagi — langsung lempar ke
     * dashboard sesuai role lewat redirectByRole().
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('admin.auth.login');
    }

        public function login(Request $request): RedirectResponse
        {
            // Samakan huruf: "HRD.sahabatsawit" dianggap sama dengan "hrd.sahabatsawit"
            $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);

            $credentials = $request->validate([
                'username' => ['required', 'string'],
                'password' => ['required'],
            ]);

            if (Auth::attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();

                $user = Auth::user();

                if (! in_array($user->role, $this->allowedRoles, true)) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return back()->withErrors(['username' => 'Akun ini tidak memiliki akses ke panel.']);
                }

                return $this->redirectByRole($user);
            }

            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ])->onlyInput('username');
        }
    /**
     * Logout untuk semua role (admin, hr, general_officer, k3, personalia).
     * Setelah keluar, pengguna kembali ke halaman login.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /**
     * Arahkan user ke dashboard sesuai role-nya.
     */
    protected function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'general_officer' => redirect()->intended(route('go.dashboard')),
            'hr' => redirect()->intended(route('hr.dashboard')),
            'k3' => redirect()->intended(route('k3.dashboard')),
            'personalia' => redirect()->intended(route('personalia.dashboard')),
            default => redirect()->route('admin.login'),
        };
    }
}