<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckSingleSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        $currentSession = $request->session()->getId();

        // Cek session ID pengguna
        if (
            empty($user->session_id) ||
            !hash_equals(
                (string) $user->session_id,
                (string) $currentSession
            )
        ) {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Akun Anda telah login di perangkat lain.'
                ], 401);
            }

            return redirect()->route('login.page')
                ->with('error', 'Akun Anda telah login di perangkat lain.');
        }

        return $next($request);
    }
}
