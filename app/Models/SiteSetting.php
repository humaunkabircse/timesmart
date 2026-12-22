<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Get a setting value by key
     */
    public static function getValue($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value by key
     */
    public static function setValue($key, $value)
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Get all settings as key-value array
     */
    public static function getAll()
    {
        return static::pluck('value', 'key')->toArray();
    }

    /**
     * Preferred brand name for og:site_name, schema, and logo alt.
     * Empty strings are treated as missing so seo_og_site_name="" falls through.
     *
     * @param  array<string, mixed>|null  $settings
     */
    public static function resolveBrandName(?array $settings = null): string
    {
        $settings ??= static::getAll();
        $ogSiteName = trim((string) ($settings['seo_og_site_name'] ?? ''));
        if ($ogSiteName !== '') {
            return $ogSiteName;
        }

        $siteName = trim((string) ($settings['site_name'] ?? ''));
        if ($siteName !== '') {
            return $siteName;
        }

        return (string) config('app.name', 'TimeSmart Publication');
    }

    /**
     * Display site name (Site Settings), falling back to brand.
     *
     * @param  array<string, mixed>|null  $settings
     */
    public static function resolveSiteName(?array $settings = null): string
    {
        $settings ??= static::getAll();
        $siteName = trim((string) ($settings['site_name'] ?? ''));

        return $siteName !== '' ? $siteName : static::resolveBrandName($settings);
    }

    /**
     * Public asset URL for a stored setting path, or null when missing.
     */
    public static function resolveAssetUrl(?string $path): ?string
    {
        $path = is_string($path) ? trim($path) : '';
        if ($path === '') {
            return null;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    /**
     * Favicon URL plus explicit type/sizes for <link rel="icon"> tags.
     *
     * @return array{url: string, type: string, sizes: string}
     */
    public static function getFaviconMeta(): array
    {
        $path = static::getValue('favicon');
        $default = [
            'url' => asset('admin-assets/images/favicon.ico'),
            'type' => 'image/x-icon',
            'sizes' => 'any',
        ];

        if (!$path) {
            return $default;
        }

        $absolutePath = storage_path('app/public/' . ltrim($path, '/'));
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $typeMap = [
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
        ];
        $type = $typeMap[$extension] ?? 'image/png';
        $sizes = $extension === 'svg' ? 'any' : '512x512';

        if (is_file($absolutePath)) {
            $imageSize = @getimagesize($absolutePath);
            if ($imageSize && !empty($imageSize[0]) && !empty($imageSize[1])) {
                $sizes = $imageSize[0] . 'x' . $imageSize[1];
            }
            if (!empty($imageSize['mime'])) {
                $type = $imageSize['mime'];
            }
        }

        return [
            'url' => asset('storage/' . $path),
            'type' => $type,
            'sizes' => $sizes,
        ];
    }
}
