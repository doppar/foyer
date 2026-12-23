<?php

namespace App\Http\Middleware;

use App\Auth\EmailVerification;
use App\Models\User;
use Closure;
use Phaseolies\Http\Request;
use Phaseolies\Http\Response;
use Phaseolies\Middleware\Contracts\Middleware;
use Phaseolies\Support\Facades\Auth;

class EnsureEmailIsVerified implements Middleware
{
    /**
     * Handle an incoming request
     *
     * @param Request $request
     * @param \Closure(\Phaseolies\Http\Request) $next
     * @return \Phaseolies\Http\Response
     */
    public function __invoke(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        return $user instanceof User && EmailVerification::isPending($user)
            ? redirect('/verify-email')
            : $next($request);
    }
}
