<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('admin.login');
        }

        if (! $user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your staff account has been deactivated.'], 401);
            }

            return redirect()->route('admin.login')->withErrors([
                'email' => 'Your staff account has been deactivated.',
            ]);
        }

        if (! $user->isAdminStaff()) {
            abort(403, 'Unauthorized. Admin staff access required.');
        }

        return $next($request);
    }
}
