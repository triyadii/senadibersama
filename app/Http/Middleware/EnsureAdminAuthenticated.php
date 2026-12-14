<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    public const SESSION_KEY = 'admin_auth_signature';

    /**
     * Handle an incoming request to protected admin routes.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expectedSignature = self::currentSignature();

        if ($expectedSignature === null) {
            return redirect()
                ->route('admin.login')
                ->withErrors([
                    'auth' => 'Kredensial admin belum diatur di file .env (ADMIN_PASSWORD / ADMIN_ACCESS_TOKEN).',
                ]);
        }

        $sessionSignature = $request->session()->get(self::SESSION_KEY);

        if (is_string($sessionSignature) && hash_equals($expectedSignature, $sessionSignature)) {
            return $next($request);
        }

        // Support static access token via query parameter (?token=...) or X-Admin-Token header
        $configuredToken = (string) config('invitation.admin_access_token', '');
        $providedToken = (string) ($request->header('X-Admin-Token') ?? $request->query('token', ''));

        if ($configuredToken !== '' && $providedToken !== '' && hash_equals($configuredToken, $providedToken)) {
            $request->session()->regenerate();
            $request->session()->put(self::SESSION_KEY, $expectedSignature);

            // Strip ?token= from URL immediately so the secret token does not stay in browser history
            if ($request->isMethod('GET') && $request->query->has('token')) {
                return redirect()->route('admin.invitation.index');
            }

            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Unauthorized.'], 401);
        }

        return redirect()->route('admin.login');
    }

    /**
     * Compute a deterministic session signature from current .env credentials.
     * Rotating ADMIN_PASSWORD or ADMIN_ACCESS_TOKEN immediately invalidates old sessions.
     */
    public static function currentSignature(): ?string
    {
        $username = (string) config('invitation.admin_username', '');
        $password = (string) config('invitation.admin_password', '');
        $token = (string) config('invitation.admin_access_token', '');

        if ($password === '' && $token === '') {
            return null;
        }

        return hash_hmac('sha256', $username.'|'.$password.'|'.$token, (string) config('app.key'));
    }
}
