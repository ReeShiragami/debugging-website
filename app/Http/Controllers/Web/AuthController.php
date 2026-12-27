<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:80'],
            'password' => ['required', 'string', 'max:120'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Nama pengguna atau kata sandi tidak cocok.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Masuk cepat untuk demo/pengujian — hanya aktif saat APP_ENV=local dan DEMO_LOGIN=true.
     */
    public function demoLogin(Request $request, string $username): RedirectResponse
    {
        abort_unless(config('app.demo_login'), 404);

        $allowed = ['putra1', 'putra2', 'putri1', 'pengasuh', 'wali.siti'];
        abort_unless(in_array($username, $allowed, true), 404);

        $user = User::where('username', $username)->firstOrFail();
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('toast', ['type' => 'success', 'message' => 'Berhasil masuk sebagai ' . $user->name . '.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('toast', ['type' => 'info', 'message' => 'Anda telah keluar dari SIPAR.']);
    }
}
