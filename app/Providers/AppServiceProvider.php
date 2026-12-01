<?php

namespace App\Providers;

use App\Models\Grant;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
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
    

        // 2️⃣ So‘ng view() composerni ishga tushiramiz
        view()->composer('*', function ($view) {
            $notStatusGrantApp = Grant::whereNull('status')->count();
            $view->with('notStatusGrantApp', $notStatusGrantApp);
        });
    }
}
