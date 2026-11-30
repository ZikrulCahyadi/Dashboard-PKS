<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key, ?string $default = null): ?string
    {
        return Cache::rememberForever("app_setting_{$key}", function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("app_setting_{$key}");
    }

    public static function getLogoUrl(): string
    {
        $logo = static::get('app_logo', 'images/fr-logo.png');

        // Kotak putih polos (tanpa logo)
        if ($logo === 'blank' || $logo === 'none' || empty($logo)) {
            return 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="64" height="48" viewBox="0 0 64 48"><rect width="100%" height="100%" fill="white"/></svg>';
        }

        if ($logo === 'images/fr-logo.png') {
            return asset('images/fr-logo.png');
        }

        if (str_starts_with($logo, 'http://') || str_starts_with($logo, 'https://') || str_starts_with($logo, 'data:')) {
            return $logo;
        }

        if (file_exists(public_path($logo))) {
            return asset($logo);
        }

        $v = substr(md5($logo), 0, 8);
        return route('web.logo.active', ['v' => $v]);
    }

    public static function getAppName(): string
    {
        return static::get('app_name', config('app.name', 'Mill Performance'));
    }
}
