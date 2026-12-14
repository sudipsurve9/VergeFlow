<?php

namespace App\Services;

use App\Models\Client;

class ThemeLayoutResolver
{
    /** @var array<string, string> slug => display name */
    public const REGISTERED_LAYOUTS = [
        'layouts.app' => 'Default',
        'layouts.app_modern' => 'Modern',
        'layouts.app_classic' => 'Classic',
        'layouts.app_apparel' => 'Apparel',
        'layouts.app_webshop' => 'WebShop',
        'layouts.app_neon' => 'Neon Night',
        'layouts.app_furniture' => 'FurnitureStore',
        'layouts.app_gadgetpro' => 'GadgetPro',
        'layouts.app_ecomarket' => 'EcoMarket',
        'layouts.app_beauty' => 'Beauty Bliss',
        'layouts.app_urban' => 'Urban Street',
        'layouts.app_boutique' => 'Classic Boutique',
        'layouts.app_kids' => 'Kids World',
        'layouts.app_supermart' => 'SuperMart',
        'layouts.app_crafted' => 'Crafted Goods',
        'layouts.app_luxury' => 'Luxury Gold',
        'layouts.app_techminimal' => 'Tech Minimal',
        'layouts.app_sushi' => 'Sushi Bar',
    ];

    /** @var array<string, string> */
    public const CLIENT_THEME_MAP = [
        'default' => 'layouts.app',
        'modern' => 'layouts.app_modern',
        'classic' => 'layouts.app_classic',
        'apparel' => 'layouts.app_apparel',
        'webshop' => 'layouts.app_webshop',
        'neon-night' => 'layouts.app_neon',
        'neon' => 'layouts.app_neon',
        'luxury-gold' => 'layouts.app_luxury',
        'luxury' => 'layouts.app_luxury',
        'furniture' => 'layouts.app_furniture',
        'gadgetpro' => 'layouts.app_gadgetpro',
        'ecomarket' => 'layouts.app_ecomarket',
        'beauty-bliss' => 'layouts.app_beauty',
        'beauty' => 'layouts.app_beauty',
        'urban-street' => 'layouts.app_urban',
        'urban' => 'layouts.app_urban',
        'kids-world' => 'layouts.app_kids',
        'kids' => 'layouts.app_kids',
        'supermart' => 'layouts.app_supermart',
        'sports-zone' => 'layouts.app_supermart',
        'crafted' => 'layouts.app_crafted',
        'tech-minimal' => 'layouts.app_techminimal',
        'tech-hub' => 'layouts.app_techminimal',
        'minimalist' => 'layouts.app_techminimal',
        'sushi' => 'layouts.app_sushi',
        'boutique' => 'layouts.app_boutique',
        'vintage' => 'layouts.app_boutique',
        'corporate' => 'layouts.app_classic',
        'eco' => 'layouts.app_ecomarket',
        'gadget' => 'layouts.app_gadgetpro',
    ];

    public static function resolve(?Client $client, ?string $globalLayout = null): string
    {
        if ($client && filled($client->theme)) {
            $key = strtolower(trim($client->theme));
            if (isset(self::CLIENT_THEME_MAP[$key])) {
                return self::CLIENT_THEME_MAP[$key];
            }
        }

        if ($globalLayout && self::layoutExists($globalLayout)) {
            return $globalLayout;
        }

        return 'layouts.app_modern';
    }

    public static function layoutExists(string $layout): bool
    {
        return isset(self::REGISTERED_LAYOUTS[$layout])
            && is_file(resource_path('views/'.str_replace('.', '/', $layout).'.blade.php'));
    }

    public static function layoutToThemeKey(?string $layout): string
    {
        if (! $layout) {
            return 'default';
        }

        if ($layout === 'layouts.app') {
            return 'default';
        }

        if (str_starts_with($layout, 'layouts.app_')) {
            return str_replace('layouts.app_', '', $layout);
        }

        return 'default';
    }

    /** @return array{themeKey: string, theme: array, c: array, storeName: string, themeLabel: string} */
    public static function storefrontThemeVars(?string $themeKey = null, ?string $layout = null): array
    {
        $themeKey = $themeKey ?? self::layoutToThemeKey($layout);
        $theme = config("storefront-themes.{$themeKey}", config('storefront-themes.default', []));
        $theme = is_array($theme) ? $theme : [];

        return [
            'themeKey' => $themeKey,
            'theme' => $theme,
            'c' => $theme['colors'] ?? [],
            'storeName' => config('app.name', 'VergeFlow'),
            'themeLabel' => $theme['label'] ?? ucfirst($themeKey),
        ];
    }

    public static function isProductionReady(string $layout): bool
    {
        if (! self::layoutExists($layout)) {
            return false;
        }

        $path = resource_path('views/'.str_replace('.', '/', $layout).'.blade.php');
        $contents = file_get_contents($path) ?: '';

        if (str_contains($contents, 'mix(')) {
            return false;
        }

        if (str_contains($contents, 'Vault64') || str_contains($contents, 'vault64')) {
            return false;
        }

        if ($layout === 'layouts.app_modern') {
            return str_contains($contents, "@yield('content')");
        }

        if (str_contains($contents, 'layouts.themes.') || str_contains($contents, 'storefront_shopify')) {
            return true;
        }

        return str_contains($contents, "@yield('content')");
    }
}
