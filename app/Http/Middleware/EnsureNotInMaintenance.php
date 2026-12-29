<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotInMaintenance
{
    /** Bakımda da açık kalan yollar: yönetim paneli, giriş akışı, bakım sayfası ve public SEO/feed endpointleri. */
    private const ALLOWED_PATHS = [
        'admin', 'admin/*', 'login', 'logout', 'two-factor-challenge', 'passkeys/login', 'passkeys/login/*',
        'forgot-password', 'reset-password', 'reset-password/*', 'impersonation', 'maintenance',
        'rss.xml', 'sitemap.xml', 'robots.txt',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $isAllowed = $request->is(self::ALLOWED_PATHS) || $request->user()?->canManageContent();

        if ($isAllowed || ! SiteSetting::value('maintenance_mode', false)) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Site şu anda bakımda.'], 503)
                ->header('Retry-After', '3600');
        }

        return redirect()->route('maintenance');
    }
}
