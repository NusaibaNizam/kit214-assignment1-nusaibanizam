<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->renderable(function (Throwable $e, $request) {

            if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {

                if ($e->getStatusCode() === 403) {
                    return null;
                }

                return response()->view(
                    'errors.error',
                    [
                        'exception' => $e,
                    ],
                    $e->getStatusCode()
                );
            }

            return response()->view(
                'errors.error',
                [
                    'exception' => $e,
                ],
                500
            );
        });
    }
}
