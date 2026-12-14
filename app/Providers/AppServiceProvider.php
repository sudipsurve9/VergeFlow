<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Setting;
use App\Services\ThemeLayoutResolver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        require_once app_path('Helpers/storefront.php');
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();

        if ($this->app->environment('production')) {
            if ($root = config('app.url')) {
                URL::forceRootUrl($root);
                if (str_starts_with($root, 'https://')) {
                    URL::forceScheme('https');
                }
            }
        }

        View::composer('*', function ($view) {
            try {
                $globalLayout = Setting::on('main')->where('key', 'site_layout')->value('value');
            } catch (\Throwable $e) {
                $globalLayout = null;
            }

            // Resolve current client (for contact info, theme, etc.) and share globally
            try {
                $host = request()->getHost();
                $parts = explode('.', $host);
                $sub = count($parts) >= 3 ? $parts[0] : null;

                $currentClient = null;
                if (auth()->check() && auth()->user()->client_id) {
                    $currentClient = \App\Models\Client::on('main')->find(auth()->user()->client_id);
                }
                if (!$currentClient && $sub && $sub !== 'www') {
                    $currentClient = \App\Models\Client::on('main')->where('subdomain', $sub)->first();
                }
                if (!$currentClient) {
                    $currentClient = \App\Models\Client::on('main')->where('domain', $host)->first();
                }
                if (!$currentClient && session('current_client_id')) {
                    $currentClient = \App\Models\Client::on('main')->find(session('current_client_id'));
                }
                if (!$currentClient && session('client_id')) {
                    $currentClient = \App\Models\Client::on('main')->find(session('client_id'));
                }
                if (!$currentClient && env('DEFAULT_CLIENT_ID')) {
                    $currentClient = \App\Models\Client::on('main')->find((int) env('DEFAULT_CLIENT_ID'));
                }
            } catch (\Throwable $e) {
                $currentClient = null;
            }

            $layout = ThemeLayoutResolver::resolve($currentClient, $globalLayout);
            $themeKey = ThemeLayoutResolver::layoutToThemeKey($layout);
            $view->with('layout', $layout);
            $view->with('themeKey', $themeKey);

            $contactPhone = $currentClient?->contact_phone ?? '';
            $contactEmail = $currentClient?->contact_email ?? '';
            $telHref = '+' . preg_replace('/[^0-9]/', '', ltrim($contactPhone, '+'));

            $storefrontPages = collect();
            $storefrontBanners = collect();
            $storefrontCategories = collect();
            try {
                $storefrontPages = \App\Models\Page::where('is_active', true)->orderBy('sort_order')->get();
                $storefrontBanners = \App\Models\Banner::where('is_active', true)->orderBy('sort_order')->get();
                $storefrontCategories = \App\Models\Category::where('is_active', true)->orderBy('name')->take(8)->get();
            } catch (\Throwable $e) {
                // Tenant tables may not exist yet.
            }

            $view->with(compact('currentClient', 'contactPhone', 'contactEmail', 'telHref', 'storefrontPages', 'storefrontBanners', 'storefrontCategories'));
        });

        View::composer(
            ['layouts.themes.*', 'layouts.partials.storefront.*', 'storefront.home.page', 'storefront.partials.home.*'],
            function ($view) {
                $data = $view->getData();
                if (isset($data['storeName'], $data['theme'])) {
                    return;
                }

                $themeKey = $data['themeKey'] ?? null;
                $layout = $data['layout'] ?? null;

                if (! $themeKey && str_starts_with($view->name(), 'layouts.themes.')) {
                    $themeKey = str_replace('layouts.themes.', '', $view->name());
                }

                $view->with(ThemeLayoutResolver::storefrontThemeVars($themeKey, $layout));
            }
        );

        View::composer('storefront.home.page', function ($view) {
            $data = $view->getData();
            $layout = $data['layout'] ?? null;
            $themeKey = $data['themeKey'] ?? ThemeLayoutResolver::layoutToThemeKey($layout);
            $pageThemeKey = $themeKey;
            $pagePreset = config("storefront-pages.{$pageThemeKey}", config('storefront-pages.default', []));
            $storeLabel = config('app.name', 'VergeFlow');

            $homeCategories = $data['categories'] ?? collect();
            $homeProducts = $data['featuredProducts'] ?? collect();
            if ($homeCategories->isEmpty()) {
                try {
                    $homeCategories = \App\Models\Category::withCount('products')->take(8)->get();
                } catch (\Throwable $e) {
                    $homeCategories = collect();
                }
            }
            if ($homeProducts->isEmpty()) {
                try {
                    $homeProducts = \App\Models\Product::with('category')->where('is_featured', 1)->take(8)->get();
                } catch (\Throwable $e) {
                    $homeProducts = collect();
                }
            }

            $view->with(compact('pageThemeKey', 'pagePreset', 'storeLabel', 'homeCategories', 'homeProducts', 'themeKey'));
        });
    }
}
