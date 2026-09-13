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

            $request->attributes->set('access_allowed', false);
            $request->attributes->set('access_event', 'two_factor_required');
            $request->attributes->set(
                'access_reason',
                'Two-Factor Authentication not completed for this session'
            );

            abort(403, 'Two-factor authentication required.');
        }

        return $next($request);
    }
}
