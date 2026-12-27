<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    /** Metin ayarları ve varsayılanları. */
    private const TEXT_SETTINGS = [
        'site_name' => 'Fresh Blogs',
        'site_tagline' => 'Fikirlerin taze hali.',
        'meta_description' => '',
        'contact_email' => '',
        'about_title' => '',
        'about_intro' => '',
        'about_content' => '',
    ];

    /** Yükleme alanı => ayar anahtarı. */
    private const IMAGE_SETTINGS = ['logo' => 'logo_path', 'og_image' => 'og_image_path'];

    public function edit(): View
    {
        $settings = ['maintenance_mode' => SiteSetting::value('maintenance_mode', false)];

        foreach (self::TEXT_SETTINGS as $key => $default) {
            $settings[$key] = SiteSetting::value($key, $default);
        }

        foreach (self::IMAGE_SETTINGS as $key) {
            $settings[$key] = SiteSetting::value($key);
        }

        return view('admin.settings.edit', ['settings' => $settings]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:80'],
            'site_tagline' => ['required', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'contact_email' => ['nullable', 'email', 'max:180'],
            'about_title' => ['nullable', 'string', 'max:180'],
            'about_intro' => ['nullable', 'string', 'max:600'],
            'about_content' => ['nullable', 'string', 'max:20000'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'og_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_og_image' => ['nullable', 'boolean'],
            'maintenance_mode' => ['nullable', 'boolean'],
        ], attributes: [
            'site_name' => 'site adı', 'site_tagline' => 'slogan', 'meta_description' => 'arama motoru açıklaması',
            'contact_email' => 'iletişim e-postası', 'about_title' => 'hakkımızda başlığı', 'about_intro' => 'hakkımızda girişi',
            'about_content' => 'hakkımızda metni', 'logo' => 'logo', 'og_image' => 'paylaşım görseli',
        ]);

        foreach (array_keys(self::TEXT_SETTINGS) as $key) {
            if ($request->has($key)) {
                SiteSetting::set($key, $validated[$key] ?? '');
            }
        }

        foreach (self::IMAGE_SETTINGS as $field => $key) {
            $this->updateImage($request, $field, $key);
        }

        SiteSetting::set('maintenance_mode', $request->boolean('maintenance_mode'), 'boolean');
        ActivityLog::record($request->user(), 'settings.updated', 'Site ayarları güncellendi.', null, ['maintenance_mode' => $request->boolean('maintenance_mode')], $request->ip());

        return back()->with('success', 'Site ayarları güncellendi.');
    }

    private function updateImage(Request $request, string $field, string $key): void
    {
        if (! $request->hasFile($field) && ! $request->boolean("remove_{$field}")) {
            return;
        }

        $oldPath = SiteSetting::value($key);
        SiteSetting::set($key, $request->file($field)?->store('site', 'public') ?? '');

        if (filled($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }
    }
}
