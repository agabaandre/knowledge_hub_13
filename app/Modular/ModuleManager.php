<?php

namespace App\Modular;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ModuleManager
{
    /** @return array<string, array{name: string, path: string, provider: string, enabled: bool}> */
    public function discover(): array
    {
        $cacheEnabled = config('module.cache.enabled', true);

        if ($cacheEnabled && app()->isBooted() && ! app()->runningInConsole()) {
            return Cache::remember(
                config('module.cache.key'),
                config('module.cache.lifetime'),
                fn () => $this->scanModules()
            );
        }

        return $this->scanModules();
    }

    /** @return array<string, array{name: string, path: string, provider: string, enabled: bool}> */
    public function enabled(): array
    {
        return array_filter(
            $this->discover(),
            fn (array $module) => $module['enabled']
        );
    }

    public function isEnabled(string $name): bool
    {
        $modules = $this->discover();

        return isset($modules[$name]) && $modules[$name]['enabled'];
    }

    /** @return array<string, array{name: string, path: string, provider: string, enabled: bool}> */
    protected function scanModules(): array
    {
        $path = config('module.path', base_path('modules'));
        $disabled = config('module.disabled', []);
        $modules = [];

        if (! is_dir($path)) {
            return [];
        }

        foreach (File::directories($path) as $directory) {
            $name = basename($directory);
            $composerFile = $directory.'/composer.json';

            if (! file_exists($composerFile)) {
                continue;
            }

            $composer = json_decode((string) file_get_contents($composerFile), true);
            $providers = $composer['extra']['laravel']['providers'] ?? [];
            $provider = $providers[0] ?? null;

            if (! $provider) {
                continue;
            }

            $modules[$name] = [
                'name' => $name,
                'path' => $directory,
                'provider' => $provider,
                'enabled' => ! in_array($name, $disabled, true),
            ];
        }

        ksort($modules);

        return $modules;
    }

    public function clearCache(): void
    {
        Cache::forget(config('module.cache.key'));
    }
}
