<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Facades\Route;
use Illuminate\Routing\Exceptions\InvalidSignatureException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function() {
            Route::middleware('web')
                ->group(base_path('routes/auth.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin'     => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'active'    => \App\Http\Middleware\EnsureUserIsActive::class,
            'abilities' => \Laravel\Sanctum\Http\Middleware\CheckAbilities::class,        // needs ALL
            'ability'   => \Laravel\Sanctum\Http\Middleware\CheckForAnyAbility::class,    // needs ANY
        ]);
    })
    /*->withExceptions(function (Exceptions $exceptions) {
        // ── ModelNotFoundException → 404 ───────────────────────
        // When Post::findOrFail() fails — show 404 instead of 500
        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Resource not found.',
                ], 404);
            }

            return response()->view('errors.404', [], 404);
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'The requested URL was not found.',
                ], 404);
            }

            // Default view already handles this — but you can customize
        });

        // ── AuthenticationException → redirect to login ────────
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthenticated. Please log in.',
                ], 401);
            }

            return redirect()->guest(route('login'));
        });

        // ── AuthorizationException → 403 ───────────────────────
        $exceptions->render(function (AuthorizationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage() ?: 'This action is not authorized.',
                ], 403);
            }
        });

        // ── ValidationException → structured JSON for API ──────
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors'  => $e->errors(),
                    // errors shape: { "field": ["message1", "message2"] }
                ], 422);
            }
            // For web requests — Laravel handles this automatically
        });

        // ── Report — send to logging service ──────────────────
        // Don't report common user errors — only real problems
        $exceptions->dontReport([
            AuthenticationException::class,
            AuthorizationException::class,
            ModelNotFoundException::class,
            ValidationException::class,
            NotFoundHttpException::class,
        ]);
        
    })->create();*/
    ->withExceptions(function (Exceptions $exceptions) {
        
        // Everything under /api returns JSON, whatever Accept header was sent.
        // This one rule fixes 401, 403, 404, 422 and 500 together.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, \Throwable $e) => $request->is('api/*') || $request->expectsJson()
        );

        // The one thing worth overriding: Laravel's default 404 message contains
        // the model class name ("No query results for model [App\Models\Post]").
        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => 'Resource not found.'], 404);
            }
            // Web: return nothing, and Laravel falls through to errors/404.blade.php
        });

        // ── Report — send to logging service ──────────────────
        // Don't report common user errors — only real problems
        $exceptions->dontReport([
            AuthenticationException::class,
            AuthorizationException::class,
            ModelNotFoundException::class,
            ValidationException::class,
            NotFoundHttpException::class,
            InvalidSignatureException::class,
        ]);
    })->create();
