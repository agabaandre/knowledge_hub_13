<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class HubMedia
{
    public static function url(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $path = trim($path);

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        if (File::exists(public_path($path))) {
            return asset($path);
        }

        $legacyRoot = rtrim((string) env('LEGACY_UPLOADS_ROOT', '/opt/homebrew/var/www/knowledge_hub/public'), '/');
        $legacyPath = $legacyRoot.'/'.(str_starts_with($path, 'uploads/') ? $path : 'uploads/'.$path);

        if (File::exists($legacyPath)) {
            return route('hub.media', ['path' => str_starts_with($path, 'uploads/') ? substr($path, 8) : $path]);
        }

        return asset('uploads/'.$path);
    }

    public static function logoUrl(?object $settings): ?string
    {
        if (! $settings || empty($settings->logo)) {
            return null;
        }

        $logo = (string) $settings->logo;

        if (str_contains($logo, '/')) {
            return self::url($logo);
        }

        return self::url('uploads/config/'.$logo);
    }

    public static function publicationCover(?string $cover, bool $external = false): string
    {
        if ($cover) {
            if ($external || preg_match('#^https?://#i', $cover)) {
                return $cover;
            }

            return self::url('uploads/publications/'.$cover) ?? asset('images/cover.png');
        }

        return asset('images/cover.png');
    }
}
