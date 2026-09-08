<?php

namespace App\Http\Middleware;

use App\Models\AccessLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class LogAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if ($request->is('css/*') || $request->is('js/*') || $request->is('*.ico')) {
            return;
        }
        try {
            AccessLog::create([
                'timestamp' => now(),
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
                'username' => Auth::user()?->name,
                'allowed' => $response->getStatusCode() < 400,
            ]);
        } catch (QueryException $e) {
            Log::error('Failed to write access log.', [
                'error_type' => get_class($e),
                'message'    => $e->getMessage(),
                'ip'         => $request->ip(),
                'url'        => $request->fullUrl(),
            ]);
        }
    }
}
