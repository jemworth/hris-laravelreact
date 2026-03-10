<?php

namespace App\Providers;

use App\Services\EssService;
use App\Services\NotificationService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        Paginator::useBootstrap();

        $notificationComposer = function ($view) {
            if (auth()->check()) {
                $notificationService = app(NotificationService::class);
                $view->with('notificationUnreadCount', $notificationService->getUnreadCount());
                $view->with('recentNotifications', $notificationService->getRecent(null, 8));
                $essService = app(EssService::class);
                $view->with('timeClockEmployees', $essService->getActiveEmployeesForTimeClock());
            } else {
                $view->with('notificationUnreadCount', 0);
                $view->with('recentNotifications', collect());
                $view->with('timeClockEmployees', collect());
            }
        };
        View::composer(['layouts.app', 'react-app'], $notificationComposer);

        $essComposer = function ($view) use ($notificationComposer) {
            $notificationComposer($view);
            if (auth()->check() && auth()->user()->employee) {
                $essService = app(EssService::class);
                $view->with('todayAttendance', $essService->getTodayAttendance(auth()->user()->employee));
            } else {
                $view->with('todayAttendance', null);
            }
        };
        View::composer('layouts.ess', $essComposer);
    }
}
