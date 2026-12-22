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

    public static function value(string $key, mixed $default = null): mixed
    {
        return Cache::remember("site-setting:{$key}", now()->addMinutes(10), function () use ($key, $default): mixed {
            $setting = static::query()->where('key', $key)->first();

            return $setting === null ? $default : match ($setting->type) {
                'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
                'integer' => (int) $setting->value,
                default => $setting->value,
            };
        });
    }

    public static function set(string $key, mixed $value, string $type = 'string'): self
    {
        $setting = static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value, 'type' => $type],
        );
        Cache::forget("site-setting:{$key}");

        return $setting;
    }
}
