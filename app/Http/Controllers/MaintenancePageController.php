<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class MaintenancePageController extends Controller
{
    /**
     * Bakım açıkken 503 koduyla bakım sayfasını gösterir; kapalıysa ana sayfaya döner.
     */
    public function __invoke(): Response|RedirectResponse
    {
        if (! SiteSetting::value('maintenance_mode', false)) {
            return redirect()->route('home');
        }

        return response()->view('errors.maintenance', status: 503)
            ->header('Retry-After', '3600');
    }
}
