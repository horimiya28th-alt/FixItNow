<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Server-side role check. Usage: role:admin  |  role:customer,provider  |  role (active check only).
 * The user is loaded from the database on every request, so a disabled or
 * demoted user loses access immediately.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'This account is disabled. Please contact an administrator.']);
        }

        if ($roles !== [] && ! $user->hasRole(...$roles)) {
            abort(403);
        }

        $response = $next($request);

        // Private pages must not be cached by the browser (back button after logout).
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}
