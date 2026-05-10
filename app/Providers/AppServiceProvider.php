<?php

namespace App\Providers;

use App\Models\ClassificationNames;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
            $classification_names = ClassificationNames::find(1);
            // Use an associative array to pass multiple variables
            $view->with(compact('classification_names'));
        });
        View::composer('*', function ($view) {
            $admin = env('ADMIN_USER');
            // Use an associative array to pass multiple variables
            $view->with(compact('admin'));
        });
    }
}
