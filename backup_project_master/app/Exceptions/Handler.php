<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\QueryException;
use PDOException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $levels = [];
    protected $dontReport = [];
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->renderable(function (QueryException $e, $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'error' => 'Database error: ' . $e->getMessage() . '. Please visit /setup to auto-configure database.',
                    'needs_setup' => true
                ], 500);
            }
        });

        $this->renderable(function (PDOException $e, $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'error' => 'Database connection failed: ' . $e->getMessage() . '. Please visit /setup to auto-configure database.',
                    'needs_setup' => true
                ], 500);
            }
        });
    }
}
