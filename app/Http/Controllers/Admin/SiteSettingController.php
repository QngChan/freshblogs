<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => [
                'site_name' => SiteSetting::value('site_name', 'Fresh Blogs'),
                'site_tagline' => SiteSetting::value('site_tagline', 'Fikirlerin taze hali.'),
                'maintenance_mode' => SiteSetting::value('maintenance_mode', false),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'site_tagline' => ['required', 'string', 'max:180'],
            'maintenance_mode' => ['nullable', 'boolean'],
        ]);

        SiteSetting::set('site_name', $validated['site_name']);
        SiteSetting::set('site_tagline', $validated['site_tagline']);
        SiteSetting::set('maintenance_mode', $request->boolean('maintenance_mode'), 'boolean');
        ActivityLog::record($request->user(), 'settings.updated', 'Site ayarları güncellendi.', null, ['maintenance_mode' => $request->boolean('maintenance_mode')], $request->ip());

        return back()->with('success', 'Site ayarları güncellendi.');
    }
}
