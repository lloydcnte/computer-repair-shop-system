<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Only let users with one of the given roles through.
     * Everyone else is sent to the page that belongs to their own role.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Deactivated while logged in: sign them out right away
        if (! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['username' => 'Your account has been deactivated. Please contact the admin.']);
        }

        if (! in_array($user->role, $roles, true)) {
            return redirect($user->homePath());
        }

        return $next($request);
    }
}
