<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotInMaintenance
{
    /** Bakımda da açık kalan yollar: yönetim paneli ve giriş akışı. */
    private const ALLOWED_PATHS = [
        'admin', 'admin/*', 'login', 'logout', 'two-factor-challenge', 'passkeys/login', 'passkeys/login/*',
        'forgot-password', 'reset-password', 'reset-password/*', 'impersonation',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $isAllowed = $request->is(self::ALLOWED_PATHS) || $request->user()?->canManageContent();

        if ($isAllowed || ! SiteSetting::value('maintenance_mode', false)) {
            return $next($request);
        }

        $response = $request->expectsJson()
            ? response()->json(['message' => 'Site şu anda bakımda.'], 503)
            : response()->view('errors.maintenance', status: 503);

        return $response->header('Retry-After', '3600');
    }
}
