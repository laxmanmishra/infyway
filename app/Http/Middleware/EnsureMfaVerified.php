<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Str;

class EnsureMfaVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if (! $user->mfa_enabled) {
            return $next($request);
        }

        if (empty($user->mfa_secret_encrypted)) {
            return $next($request);
        }

        if ($request->session()->get('mfa_verified') === true) {
            return $next($request);
        }

        if (Str::startsWith($request->path(), 'mfa')) {
            return $next($request);
        }

        return redirect()->route('mfa.challenge');
    }
}
