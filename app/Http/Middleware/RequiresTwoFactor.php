<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AccessLog;
use Illuminate\Support\Facades\Auth;

class RequiresTwoFactor
{
    /**
     * Block authenticated users who have not completed the Two-Factor Authentication challenge.
     * Logs the denial and aborts with HTTP 403 before the controller runs.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && !session('two_factor_passed')) {

            // Log BEFORE abort() — abort throws an exception, so anything
            // after it in this method will never execute.
            AccessLog::create([
                'timestamp'   => now(),
                'ip'          => $request->ip(),
                'url'         => $request->fullUrl(),
                'username'    => Auth::user()->name,
                'allowed'     => false,
                'method'      => $request->method(),
                'path'        => $request->path(),
                'route_name'  => optional($request->route())->getName() ?? 'unknown',
                'status_code' => 403,
                'event'       => 'two_factor_required',
                'reason'      => 'Two-Factor Authentication not completed for this session',
                'user_agent'  => $request->userAgent(),
            ]);

            // Laravel automatically renders resources/views/errors/403.blade.php
            abort(403, 'Two-factor authentication required.');
        }

        return $next($request);
    }
}
