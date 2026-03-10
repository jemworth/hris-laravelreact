<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();
        $this->configureRouteModelBindings();

        $this->routes(function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60);
        });
    }

    /**
     * Configure custom route model bindings.
     */
    protected function configureRouteModelBindings(): void
    {
        Route::bind('sss_range', fn ($value) => \App\Models\SssContributionRange::findOrFail($value));
        Route::bind('philhealth_range', fn ($value) => \App\Models\PhilhealthContributionRange::findOrFail($value));
        Route::bind('pagibig_range', fn ($value) => \App\Models\PagibigContributionRange::findOrFail($value));
        Route::bind('notification', fn ($value) => \App\Models\AppNotification::findOrFail($value));
        Route::bind('role', fn ($value) => \Spatie\Permission\Models\Role::findOrFail($value));
        Route::bind('permission', fn ($value) => \Spatie\Permission\Models\Permission::findOrFail($value));
    }
}
