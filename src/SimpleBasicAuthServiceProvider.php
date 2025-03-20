<?php

declare(strict_types=1);

namespace Hryha\SimpleBasicAuth;

use Illuminate\Support\ServiceProvider;

class SimpleBasicAuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/simple-basic-auth.php', 'simple-basic-auth');
    }

    public function register(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/simple-basic-auth.php' => config_path('simple-basic-auth.php'),
            ], 'config');
        }
    }
}
