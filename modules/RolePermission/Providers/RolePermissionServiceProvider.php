<?php

namespace Modules\RolePermission\Providers;

use Illuminate\Routing\Route;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Modules\Core\Events\UserDeletedEvent;
use Modules\Core\Services\PermissionRegistry;
use Modules\Core\Events\UserCreateAndUpdateEvent;
use Modules\RolePermission\Gateway\AccessGateway;
use Modules\RolePermission\Enums\RolePermissionEnum;
use Modules\RolePermission\Database\Seeders\RoleSeeder;
use Modules\RolePermission\Helpers\PermissionMiddleware;
use Modules\RolePermission\Gateway\RolePermissionGateway;
use Modules\Core\Interfaces\Access\AccessGatewayInterface;
use Modules\RolePermission\Database\Seeders\PermissionSeeder;
use Modules\RolePermission\Database\Seeders\SuperAdminSeeder;
use Modules\RolePermission\Enums\UserDepartmentPermissionEnum;
use Modules\RolePermission\Listeners\UserDepartmentRoleCreate;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\RolePermission\Listeners\DeleteUserRole;

class RolePermissionServiceProvider extends ServiceProvider
{

    public function register()
    {
        $this->addConfigFiles();
        $this->addMacro();
        $this->app->register(RouteServiceProvider::class);
    }

    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
        $this->addListener();
        $this->addBinding();
        $this->addLang();
        $this->addPermissionEnum();
        $this->addSeeder();

        Gate::before(function ($user, $ability) {
            if ($user->isRoleManagerSystem()) {
                return true;
            }
        });

        Event::listen(UserDeletedEvent::class, DeleteUserRole::class);
    }


    private function addConfigFiles()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../Config/permission.php',
            'permission'
        );

        $this->mergeConfigFrom(
            __DIR__ . '/../Config/user_department.php',
            'user_department'
        );

        $this->mergeConfigFrom(
            __DIR__ . '/../Config/role_permission.php',
            'role_permission_module'
        );
    }

    private function addMacro()
    {
        Route::macro('permissions', function (...$permissions) {
            /** @var Route $this */
            return $this->middleware(PermissionMiddleware::any(...$permissions));
        });

        Route::macro('allPermissions', function (...$permissions) {
            /** @var Route $this */
            return $this->middleware(PermissionMiddleware::all(...$permissions));
        });
    }

    private function addListener()
    {
        Event::listen(UserCreateAndUpdateEvent::class, UserDepartmentRoleCreate::class);
    }

    private function addBinding()
    {
        $this->app->bind(RolePermissionGatewayInterface::class, RolePermissionGateway::class);
        $this->app->bind(AccessGatewayInterface::class, AccessGateway::class);
    }

    private function addLang()
    {
        $this->loadJsonTranslationsFrom(__DIR__ . '/../Lang');
        $this->loadTranslationsFrom(__DIR__ . '/../Lang', 'role-permissions');
    }

    private function addPermissionEnum()
    {
        PermissionRegistry::register(
            RolePermissionEnum::class,
            UserDepartmentPermissionEnum::class,
        );
    }

    private function addSeeder()
    {
        DatabaseSeeder::$seeders[] = RoleSeeder::class;
        DatabaseSeeder::$seeders[] = PermissionSeeder::class;
        DatabaseSeeder::$seeders[] = SuperAdminSeeder::class;
    }
}
