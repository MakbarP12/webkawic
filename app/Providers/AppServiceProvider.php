<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use App\Services\SiteSettingsService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SiteSettingsService::class);
        // Register Cashify payment service (stub)
        $this->app->singleton(\App\Services\CashifyService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->shareSettingsToViews();
    }

    /**
     * Share site settings to all views via View Composer.
     */
    protected function shareSettingsToViews(): void
    {
        View::composer('*', function ($view) {
            // Only load once per request via static cache
            static $loaded = false;
            static $siteSettings = null;
            static $siteBanners = null;
            static $siteCss = null;

            if (!$loaded) {
                try {
                    $service = app(SiteSettingsService::class);
                    $siteSettings = $service->all();
                    $siteBanners = $service->banners();
                    $siteCss = $service->cssVariables();
                } catch (\Exception $e) {
                    // Table doesn't exist yet (pre-migration)
                    $siteSettings = [];
                    $siteBanners = collect();
                    $siteCss = '';
                }
                $loaded = true;
            }

            $view->with('siteSettings', $siteSettings);
            $view->with('siteBanners', $siteBanners);
            $view->with('siteCssVars', $siteCss);
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null
        );
    }
}
