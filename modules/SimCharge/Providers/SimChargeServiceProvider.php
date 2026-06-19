<?php

namespace Modules\SimCharge\Providers;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Modules\Core\Interfaces\SimCharge\SimChargeGatewayInterface;
use Modules\Core\Services\PermissionRegistry;
use Modules\SimCharge\Events\SimChargeRequested;
use Modules\SimCharge\Contracts\ChargeCombination;
use Modules\SimCharge\Database\Seeder\OperatorSeeder;
use Modules\SimCharge\Listeners\UpdateSimChargeToUsed;
use Modules\SimCharge\Enums\Permissions\SimChargePermissionEnum;
use Modules\SimCharge\Enums\Permissions\SimChargeReqPermissionEnum;
use Modules\SimCharge\Gateway\SimChargeGateway;
use Modules\SimCharge\Listeners\CreateAndAssignSimChargeRequisition;
use Modules\SimCharge\Services\Combination\GreedyCombinationService;

class SimChargeServiceProvider extends ServiceProvider
{

    public function register()
    {
        $this->app->register(RouteSimChargeServiceProvider::class);
    }

    public function boot()
    {
        $this->loadMigrationsFrom(realpath(__DIR__ . '/../Database/Migrations'));

        $this->app->bind(ChargeCombination::class, GreedyCombinationService::class);
        $this->app->bind(SimChargeGatewayInterface::class, SimChargeGateway::class);

        $this->loadTranslationsFrom(__DIR__ . '/../Lang', 'simCharges');
        $this->loadJsonTranslationsFrom(__DIR__ . '/../Lang');

        $this->addPermissionEnum();

        Event::listen(
            SimChargeRequested::class,
            UpdateSimChargeToUsed::class,
        );

        Event::listen(
            SimChargeRequested::class,
            CreateAndAssignSimChargeRequisition::class,
        );

        DatabaseSeeder::$seeders[] = OperatorSeeder::class;

        $this->mergeConfigFrom(
            __DIR__ . '/../Config/sim_charge.php',
            'sim_charge_module'
        );
    }

    private function addPermissionEnum(): void
    {
        PermissionRegistry::register(
            SimChargePermissionEnum::class,
            SimChargeReqPermissionEnum::class,
        );
    }
}
