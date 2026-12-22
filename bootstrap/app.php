<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureContentManager;
use App\Http\Middleware\EnsureNotInMaintenance;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Models\ExceptionLog;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);
        $middleware->alias([
            'admin' => EnsureAdmin::class,
            'content.manager' => EnsureContentManager::class,
        ]);

        $middleware->web(append: [
            EnsureNotInMaintenance::class,
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->reportable(function (Throwable $exception): void {
            try {
                $request = request();
                $user = $request->user();

                ExceptionLog::query()->create([
                    'exception' => $exception::class,
                    'message' => $exception->getMessage() ?: 'Bilinmeyen uygulama hatası.',
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                    'trace' => $exception->getTraceAsString(),
                    'method' => $request->method(),
                    'url' => $request->fullUrl(),
                    'user_id' => $user?->id,
                    'user_name' => $user?->name,
                    'user_email' => $user?->email,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'accept_language' => $request->header('Accept-Language'),
                    'referer' => $request->header('Referer'),
                    'route_name' => $request->route()?->getName(),
                    'environment' => app()->environment(),
                ]);
            } catch (Throwable) {
                // Logging an exception must never replace the original failure.
            }
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
