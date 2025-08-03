<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\AuthService\AuthManager;
use App\Services\AuthService\AuthServices;
use Illuminate\Support\Facades\Schema;
use App\Enums\AppEnvironment;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthManager::class, AuthServices::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (in_array(app()->environment(), [
            AppEnvironment::PRODUCTION->value,
            AppEnvironment::UAT->value,
            AppEnvironment::DEVELOPMENT->value,
        ])) {
            $this->app['request']->server->set('HTTPS', 'on');
            URL::forceScheme('https');
        }
        Schema::defaultStringLength(191);
    }
}
