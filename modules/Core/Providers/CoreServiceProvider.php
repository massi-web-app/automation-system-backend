<?php

namespace Modules\Core\Providers;


use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

class CoreServiceProvider extends ServiceProvider
{

    public function register()
    {
        $providers = require __DIR__ . '/../Config/ModuleRegister.php';

        foreach ($providers as $provider) {
            if (class_exists($provider)) {
                $this->app->register($provider);
            }
        }

        $this->mergeConfigFrom(
            __DIR__ . '/../Config/telescope.php',
            'telescope'
        );

        if ($this->app->environment('local') && class_exists(\Laravel\Telescope\TelescopeServiceProvider::class)) {

            $this->app->register(\Laravel\Telescope\TelescopeServiceProvider::class);
            $this->app->register(TelescopeServiceProvider::class);
        }
    }

    public function boot()
    {
        Relation::morphMap([
            'user' => config('user_module.user_model'),
            'role' => config('role_permission_module.role_model'),
        ]);
    }
}
