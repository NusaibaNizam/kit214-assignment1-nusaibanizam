<?php

namespace App\Http\Middleware;

use App\Models\AccessLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LogAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        /*
         * Save the logged-in user before the request runs.
         * This is needed for logout because Auth::user() becomes null
         * after the logout controller executes.
         */
        $request->attributes->set(
            'access_username_before',
            Auth::user()?->name
        );

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        /*
         * Do not create log rows for static assets.
         * Adjust these paths if your assets use a different structure.
         */
        if (
            $request->is('css/*') ||
            $request->is('js/*') ||
            $request->is('images/*') ||
            $request->is('*.ico')
        ) {
            return;
        }

        try {
            $statusCode = $response->getStatusCode();

            /*
             * Controllers can explicitly say whether an operation
             * was allowed. This fixes failed login attempts, which
             * normally return HTTP 302.
             */
            $explicitAllowed = $request->attributes->get('access_allowed');

            if ($explicitAllowed !== null) {
                $allowed = (bool) $explicitAllowed;
            } else {
                $allowed =
                    $statusCode < 400 &&
                    ! $request->attributes->get('access_denied', false);
            }

            $event = $request->attributes->get(
                'access_event',
                $this->eventFromStatus($statusCode)
            );

            $reason = $request->attributes->get(
                'access_reason',
                $this->reasonFromStatus($statusCode)
            );

            $username =
                Auth::user()?->name ??
                $request->attributes->get('access_username_before');

            $route = $request->route();

            AccessLog::create([
                'timestamp' => now(),
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
                'username' => $username,
                'allowed' => $allowed,
                'method' => $request->method(),
                'path' => $request->getPathInfo(),
                'route_name' => $route?->getName(),
                'status_code' => $statusCode,
                'event' => $event,
                'reason' => $reason,
                'user_agent' => $request->userAgent(),
            ]);
        } catch (Throwable $e) {
            Log::error('Failed to write access log.', [
                'error_type' => get_class($e),
                'message' => $e->getMessage(),
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
        }
    }

    private function eventFromStatus(int $statusCode): string
    {
        return match (true) {
            $statusCode === 403 => 'forbidden',
            $statusCode === 404 => 'not_found',
            $statusCode >= 500 => 'server_error',
            $statusCode >= 400 => 'request_error',
            default => 'request',
        };
    }

    private function reasonFromStatus(int $statusCode): string
    {
        return match (true) {
            $statusCode === 403 => 'Access forbidden',
            $statusCode === 404 => 'Page not found',
            $statusCode >= 500 => 'Server error',
            $statusCode >= 400 => 'Request failed',
            default => 'Request completed',
        };
    }
}
