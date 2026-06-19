<?php

namespace Modules\User\Providers;

use Modules\User\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\User\Http\Middleware\AuthApi;
use Modules\User\Gateway\LocalUserGateway;
use Modules\Core\Services\PermissionRegistry;
use Modules\User\Enums\ColleaguePermissionEnum;
use Modules\Department\Gateway\DepartmentGateway;
use Modules\User\Database\Seeder\UserTableSeeder;
use Modules\Core\Interfaces\User\UserGatewayInterface;
use Modules\RolePermission\Gateway\RolePermissionGateway;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\Core\Interfaces\Department\DepartmentGatewayInterface;
use Modules\User\Enums\UserPermissionEnum;
use Illuminate\Support\Facades\Event;
use Modules\Core\Events\UserDeletedEvent;
use Modules\User\Listeners\DeleteUserColleague;

class UserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //Load All Config The Modules
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
        $this->app->bind(UserGatewayInterface::class, LocalUserGateway::class);
        $this->app->bind(RolePermissionGatewayInterface::class, RolePermissionGateway::class);
        $this->app->bind(DepartmentGatewayInterface::class, DepartmentGateway::class);

        $this->registerConfig();
        DatabaseSeeder::$seeders[] = UserTableSeeder::class;
    }

    public function boot()
    {
        Route::middlewareGroup('auth.api', [
            AuthApi::class,
        ]);

        $this->loadTranslationsFrom(__DIR__ . '/../Lang', 'users');
        $this->loadJsonTranslationsFrom(__DIR__ . '/../lang');

        PermissionRegistry::register(UserPermissionEnum::class, ColleaguePermissionEnum::class);
        Event::listen(UserDeletedEvent::class, DeleteUserColleague::class);

        Route::bind('userTrashed', function (string $value) {
            return User::whereKey($value)->onlyTrashed()->firstOrFail();
        });
    }

    private function registerConfig()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../Config/sanctum.php',
            'sanctum'
        );

        $this->mergeConfigFrom(
            __DIR__ . '/../Config/user.php',
            'user_module'
        );

        $this->mergeConfigFrom(
            __DIR__ . '/../Config/image.php',
            'intervention_image'
        );

        config([
            'auth.providers.users.model' => User::class,
            'auth.defaults.guard' => 'api',
        ]);
    }
}
