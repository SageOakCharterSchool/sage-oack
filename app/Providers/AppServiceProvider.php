<?php

namespace App\Providers;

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
        if(env('FORCE_HTTPS')) {
            $this->app['request']->server->set('HTTPS','on');
            \URL::forceScheme('https');
        }
        if (getenv("APP_ENV") != "local") {
            \Debugbar::disable();
        }
    }
}
