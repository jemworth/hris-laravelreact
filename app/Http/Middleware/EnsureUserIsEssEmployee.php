<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Ensures the user has employee role and a linked employee record for ESS access.
 */
class EnsureUserIsEssEmployee
{
    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user || !$user->hasRole('employee')) {
            return redirect()->route('dashboard');
        }

        if (!$user->employee) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
