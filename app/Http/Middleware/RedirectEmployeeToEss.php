<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Redirects employees with linked employee record to ESS dashboard.
 */
class RedirectEmployeeToEss
{
    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user && $user->hasRole('employee') && $user->employee) {
            return redirect()->route('ess.dashboard');
        }

        return $next($request);
    }
}
