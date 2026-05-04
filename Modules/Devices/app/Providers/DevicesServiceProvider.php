<?php

namespace Modules\Devices\app\Providers;

use Illuminate\Support\ServiceProvider;

class DevicesServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
    }
}
