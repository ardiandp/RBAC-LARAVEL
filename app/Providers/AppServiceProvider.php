<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\MenuService;
use Illuminate\Support\Facades\View;

use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        //
        View::composer('partials.sidebar', function ($view) {
        $user = auth()->user();

        $menus = $user
            ? app(MenuService::class)->getVisibleMenus($user)
            : collect();

        $view->with('menus', $menus);
    });

    Gate::before(function (User $user, string $ability) {
    return $user->hasPermission($ability) ? true : null;
        });
    }
}
