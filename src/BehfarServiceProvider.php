<?php

namespace IAliReza\BehfarPayment;

use Illuminate\Support\ServiceProvider;

class BehfarServiceProvider extends ServiceProvider
{
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/behfar.php' => config_path('behfar.php'),
            ], 'behfar-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'behfar-migrations');
        }

        $this->loadRoutesFrom(__DIR__.'/Routes/web.php');
    }

    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/behfar.php', 'behfar'
        );

        $this->app->singleton('behfar', function ($app) {
            return new Services\BehfarService();
        });
    }
}
