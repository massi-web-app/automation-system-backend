<?php

namespace Modules\Department\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Modules\Core\Services\PermissionRegistry;
use Modules\Department\Gateway\DepartmentGateway;
use Modules\Core\Events\SetManagerForTheDepartmentEvent;
use Modules\Core\Interfaces\Department\DepartmentGatewayInterface;
use Modules\Department\Enums\DepartmentPermission;
use Modules\Department\Listeners\SetManagerForTheDepartmentListeners;

class DepartmentServiceProvider extends ServiceProvider
{

    public function register() {}

    public function boot()
    {
        //config event
        Event::listen(SetManagerForTheDepartmentEvent::class, SetManagerForTheDepartmentListeners::class);

        $this->loadRoutesFrom(realpath(__DIR__ . '/../Routes/api.php'));
        $this->loadMigrationsFrom(realpath(__DIR__ . '/../Database/Migrations'));

        $this->app->bind(DepartmentGatewayInterface::class, DepartmentGateway::class);

        $this->mergeConfigFrom(
            __DIR__ . '/../Config/department.php',
            'department_module'
        );

        $this->loadTranslationsFrom(__DIR__ . '/../Lang', 'departments');
        $this->loadJsonTranslationsFrom(__DIR__ . '/../lang');

        PermissionRegistry::register(DepartmentPermission::class,);
    }
}
