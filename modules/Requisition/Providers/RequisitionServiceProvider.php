<?php

namespace Modules\Requisition\Providers;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\File;
use Modules\Requisition\Database\Seeders\ActionTypeSeeder;
use Modules\Requisition\Database\Seeders\AssignmentStrategySeeder;
use Modules\Requisition\Database\Seeders\RequisitionSettingSeeder;
use Modules\Requisition\Models\RequisitionTemplate;
use Modules\Requisition\Models\RequisitionType;

class RequisitionServiceProvider extends ServiceProvider
{

    public function register()
    {
        $this->app->register(RequisitionRouteServiceProvider::class);
        $this->app->register(RequisitionEventServiceProvider::class);
        $this->app->register(RequisitionRepositoryServiceProvider::class);
        $this->app->register(RequisitionAuthServiceProvider::class);

        $this->addConfigFiles();
    }

    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
        $this->addMacro();

        $this->loadTranslationsFrom(__DIR__ . '/../Lang', 'requisitions');
        $this->loadJsonTranslationsFrom(__DIR__ . '/../lang');

        DatabaseSeeder::$seeders[] = AssignmentStrategySeeder::class;
        DatabaseSeeder::$seeders[] = ActionTypeSeeder::class;
        DatabaseSeeder::$seeders[] = RequisitionSettingSeeder::class;

        Relation::enforceMorphMap([
            'requisition_type' => RequisitionType::class,
            'requisition_template' => RequisitionTemplate::class,
        ]);
    }

    private function addConfigFiles()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../Config/strategy.php',
            'strategy'
        );

        $this->mergeConfigFrom(
            __DIR__ . '/../Config/action_type.php',
            'action_type'
        );

        $this->mergeConfigFrom(
            __DIR__ . '/../Config/requisition.php',
            'requisition_module'
        );
    }

    private function addMacro()
    {
        $types = $this->getFileType();
        File::macro('requisitionFile', fn() => File::types($types)->max('5mb'));
    }

    private function getFileType(): array
    {
        return [
            'jpg',
            'jpeg',
            'png',
            'gif',
            'mp4',
            'avi',
            'mkv',
            'mov',
            'pdf',
            'doc',
            'docx',
            'zip',
            'rar',
            'txt',
            'text',
            'xls',
            'xlsx',
            'ppt',
            'pptx',
            'mp3',
            'wmv',
        ];
    }
}
