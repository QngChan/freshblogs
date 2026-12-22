<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotInMaintenance
{
    public function handle(Request $request, Closure $next): Response
    {
        $isException = $request->routeIs('maintenance')
            || $request->is('admin/*')
            || $request->is('login', 'register', 'forgot-password', 'reset-password/*')
            || $request->user()?->canManageContent();

        if (! $isException && SiteSetting::value('maintenance_mode', false)) {
            return redirect()->route('maintenance');
        }

        return $next($request);
    }
}
