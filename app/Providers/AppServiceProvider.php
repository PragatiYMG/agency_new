<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\Industry;
use App\Models\Location;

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
        View::composer('*', function ($view) {
            $view->with('footerCategories', Category::with('subcategories')->orderBy('name')->get());
            $view->with('footerIndustries', Industry::orderBy('name')->limit(20)->get());
            $view->with('footerLocations', Location::orderBy('city')->limit(20)->get());
        });
    }
}
