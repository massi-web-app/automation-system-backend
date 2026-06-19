<?php

namespace Modules\Product\Providers;

use Modules\User\Models\Colleague;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Modules\Core\Events\UserDeletedEvent;
use Modules\Department\Models\Department;
use Modules\User\Gateway\LocalUserGateway;
use Modules\Product\Gateway\ReceiptGateway;
use Modules\Core\Services\PermissionRegistry;
use Modules\Product\Events\SerialItemDeletedEvent;
use Illuminate\Database\Eloquent\Relations\Relation;
use Modules\Product\Listeners\DecrementBatchQuantity;
use Modules\Product\Listeners\DecrementTotalQuantity;
use Modules\Core\Interfaces\User\UserGatewayInterface;
use Modules\Product\Database\Seeder\InputTypeTableSeeder;
use Modules\Product\Enums\Permissions\UnitPermissionEnum;
use Modules\RolePermission\Gateway\RolePermissionGateway;
use Modules\Core\Interfaces\Receipt\ReceiptGatewayInterface;
use Modules\Product\Enums\Permissions\ProductPermissionEnum;
use Modules\Product\Enums\Permissions\ReceiptPermissionEnum;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\Product\Enums\Permissions\CompositionPermissionEnum;
use Modules\Product\Enums\Permissions\ProductAttrPermissionEnum;
use Modules\Product\Enums\Permissions\ProductCategoryPermissionEnum;
use Modules\Product\Listeners\DeleteUserRelated;
use Modules\Product\Services\ProductService\ProductRegistrationService;
use Modules\Product\Services\FormStepsService\FormStepFactory\FormStepFactory;
use Modules\Product\Services\FormStepsService\FormManager\MultiStepFormManager;
use Illuminate\Support\Facades\Route;
use Modules\Product\Models\ProductAttributeValue;

class ProductServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        $disks = config('filesystems.disks', []);
        $moduleDisks = require __DIR__ . '/../Config/filesystems.php';
        config(['filesystems.disks' => array_merge($disks, $moduleDisks)]);

        $this->app->singleton(FormStepFactory::class);
        $this->app->singleton(ProductRegistrationService::class);
        $this->app->singleton(MultiStepFormManager::class);
    }

    public function boot(): void
    {
        $this->app->bind(RolePermissionGatewayInterface::class, RolePermissionGateway::class);
        $this->app->bind(UserGatewayInterface::class, LocalUserGateway::class);
        $this->app->bind(ReceiptGatewayInterface::class, ReceiptGateway::class);

        Relation::morphMap([
            'colleague' => Colleague::class,
            'department' => Department::class,
        ]);
        $this->loadRoutesTheModule();
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
        $this->addSeeder();
        $this->addPermission();
        $this->addLang();
        $this->addEventListeners();
        $this->addConfigFile();

        Route::bind('imageAttributeValue', function (string $value) {
            return ProductAttributeValue::hasImageAttrType()
                ->findOrFail($value);
        });
    }


    private function loadRoutesTheModule(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../Routes/product_category_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/product_attribute_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/product_attribute_option_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/input_type_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/units_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/product_registration_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/product_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/product_inventory_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/product_composition_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/receipt_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/product_batch_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/category_attribute_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/product_attribute_value_api.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/my_receipt_api.php');
    }

    private function addPermission(): void
    {
        PermissionRegistry::register(
            UnitPermissionEnum::class,
            ProductPermissionEnum::class,
            ProductCategoryPermissionEnum::class,
            ProductAttrPermissionEnum::class,
            CompositionPermissionEnum::class,
            ReceiptPermissionEnum::class,
        );
    }

    private function addLang()
    {
        $this->loadTranslationsFrom(__DIR__ . '/../Lang', 'products');
        $this->loadJsonTranslationsFrom(__DIR__ . '/../lang');
    }

    private function addSeeder()
    {
        DatabaseSeeder::$seeders[] = InputTypeTableSeeder::class;
    }

    private function addEventListeners()
    {
        Event::listen(
            SerialItemDeletedEvent::class,
            DecrementBatchQuantity::class,
        );

        Event::listen(
            SerialItemDeletedEvent::class,
            DecrementTotalQuantity::class,
        );

        Event::listen(UserDeletedEvent::class, DeleteUserRelated::class);
    }

    private function addConfigFile()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../Config/product.php',
            'product_module'
        );
    }
}
