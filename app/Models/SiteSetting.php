<?php

namespace App\Models;

use Database\Factories\SiteSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    /** @use HasFactory<SiteSettingFactory> */
    use HasFactory;

    protected $fillable = ['key', 'value', 'type'];

    private const CACHE_KEY = 'site-settings';

    public static function value(string $key, mixed $default = null): mixed
    {
        $settings = Cache::remember(self::CACHE_KEY, now()->addMinutes(10), fn (): array => static::query()
            ->get(['key', 'value', 'type'])
            ->keyBy('key')
            ->map(fn (self $setting): array => ['value' => $setting->value, 'type' => $setting->type])
            ->all());

        if (! isset($settings[$key])) {
            return $default;
        }

        return match ($settings[$key]['type']) {
            'boolean' => filter_var($settings[$key]['value'], FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $settings[$key]['value'],
            default => $settings[$key]['value'],
        };
    }

    public static function set(string $key, mixed $value, string $type = 'string'): self
    {
        $setting = static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value, 'type' => $type],
        );
        if ($key === 'maintenance_mode') {
            Cache::flush();
        } else {
            Cache::forget(self::CACHE_KEY);
        }

        return $setting;
    }
}
