<?php

namespace App\Providers;

use App\Models\PortalSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view): void {
            $request = request();
            $portalSettings = $request->attributes->get('portal_settings');

            if ($portalSettings === null) {
                $portalSettings = PortalSetting::query()->pluck('value', 'key');
                $request->attributes->set('portal_settings', $portalSettings);
            }

            $view->with('portalSettings', $portalSettings);
        });
    }
}
