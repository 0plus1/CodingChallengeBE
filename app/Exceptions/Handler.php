<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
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
     * Render API authentication errors as JSON regardless of the Accept header.
     */
    public function register(): void
    {
        $this->shouldRenderJsonWhen(
            fn (Request $request, Throwable $exception): bool => $request->expectsJson()
                || ($exception instanceof AuthenticationException && $request->is('api/*'))
        );
    }
}
