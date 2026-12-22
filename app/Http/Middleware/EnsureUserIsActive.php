<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['detail' => 'Your account has been deactivated. Contact an administrator.'], 403);
            }

            return redirect()->route('login')->withErrors([
                'username' => 'Your account has been deactivated. Contact an administrator.',
            ]);
        }

        return $next($request);
    }
}
