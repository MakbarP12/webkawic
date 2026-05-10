<?php

namespace App\Services;

use App\Models\WebConfig;
use App\Models\Banner;
use Illuminate\Support\Facades\Cache;

class SiteSettingsService
{
    private const CACHE_KEY = 'web_configs_all';
    private const CACHE_TTL = 3600; // 1 hour

    /**
     * Get all settings as key=>value map (cached)
     */
    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return WebConfig::allAsMap();
        });
    }

    /**
     * Get single setting value
     */
    public function get(string $key, $default = null): ?string
    {
        $all = $this->all();
        return $all[$key] ?? $default;
    }

    /**
     * Check boolean setting
     */
    public function isEnabled(string $key): bool
    {
        $val = $this->get($key, 'false');
        return in_array(strtolower((string) $val), ['true', '1', 'yes', 'on']);
    }

    /**
     * Get active banners (cached)
     */
    public function banners(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember('banners_active', self::CACHE_TTL, function () {
            return Banner::active()->get();
        });
    }

    /**
     * Generate CSS variables string from color settings
     */
    public function cssVariables(): string
    {
        $settings = $this->all();

        return implode("\n", [
            ':root {',
            '  --primary-color: ' . ($settings['primary_color'] ?? '#d4af37') . ';',
            '  --secondary-color: ' . ($settings['secondary_color'] ?? '#8c6b1f') . ';',
            '  --accent-color: ' . ($settings['accent_color'] ?? '#ffffff') . ';',
            '  --bg-color: ' . ($settings['bg_color'] ?? '#0e0e0e') . ';',
            '  --card-bg: ' . ($settings['card_bg_color'] ?? 'rgba(255,255,255,0.03)') . ';',
            '  --text-color: ' . ($settings['text_color'] ?? '#f5f5f5') . ';',
            '}',
        ]);
    }

    /**
     * Clear cache - call after admin updates settings
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget('banners_active');
    }
}
