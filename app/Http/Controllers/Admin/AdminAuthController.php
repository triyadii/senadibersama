<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureAdminAuthenticated;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    /**
     * Show the static admin login page.
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        $expectedSignature = EnsureAdminAuthenticated::currentSignature();
        $sessionSignature = $request->session()->get(EnsureAdminAuthenticated::SESSION_KEY);

        if ($expectedSignature !== null && is_string($sessionSignature) && hash_equals($expectedSignature, $sessionSignature)) {
            return redirect()->route('admin.invitation.index');
        }

        return view('admin.login');
    }

    /**
     * Authenticate using static .env credentials (username + password) or static access token.
     */
    public function login(Request $request): RedirectResponse
    {
        $expectedSignature = EnsureAdminAuthenticated::currentSignature();

        if ($expectedSignature === null) {
            return back()->withErrors([
                'auth' => 'Kredensial admin belum diatur di file .env (ADMIN_PASSWORD atau ADMIN_ACCESS_TOKEN).',
            ]);
        }

        $configuredUsername = (string) config('invitation.admin_username', '');
        $configuredPassword = (string) config('invitation.admin_password', '');
        $configuredToken = (string) config('invitation.admin_access_token', '');

        $providedToken = trim((string) $request->input('access_token', ''));

        // Mode 1: Static Access Token login
        if ($providedToken !== '') {
            if ($configuredToken !== '' && hash_equals($configuredToken, $providedToken)) {
                $request->session()->regenerate();
                $request->session()->put(EnsureAdminAuthenticated::SESSION_KEY, $expectedSignature);

                return redirect()
                    ->route('admin.invitation.index')
                    ->with('status', 'Berhasil masuk menggunakan token akses admin.');
            }

            return back()
                ->withInput($request->only('login_mode'))
                ->withErrors(['access_token' => 'Token akses tidak valid.']);
        }

        // Mode 2: Static Username + Password login
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $isValidUsername = $configuredUsername !== '' && hash_equals($configuredUsername, trim($validated['username']));
        $isValidPassword = $configuredPassword !== '' && hash_equals($configuredPassword, $validated['password']);

        if ($isValidUsername && $isValidPassword) {
            $request->session()->regenerate();
            $request->session()->put(EnsureAdminAuthenticated::SESSION_KEY, $expectedSignature);

            return redirect()
                ->route('admin.invitation.index')
                ->with('status', 'Selamat datang di Studio Manajemen Undangan!');
        }

        return back()
            ->withInput($request->only('username', 'login_mode'))
            ->withErrors(['auth' => 'Username atau password admin tidak sesuai.']);
    }

    /**
     * Log out the active admin session.
     */
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(EnsureAdminAuthenticated::SESSION_KEY);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('status', 'Anda telah keluar dari panel admin.');
    }
}
