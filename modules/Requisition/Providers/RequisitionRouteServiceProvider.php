<?php

namespace Modules\Requisition\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Modules\Requisition\Models\Requisition;
use Modules\Requisition\Models\RequisitionFlow;

class RequisitionRouteServiceProvider extends ServiceProvider
{
    protected string $modulePath = __DIR__ . '/../';

    public function boot()
    {
        parent::boot();
        $this->mapRoutes();

        Route::bind('openFlow', function (string $value) {
            return RequisitionFlow::with('requisition')
                ->ActionNull()
                ->findOrFail($value);
        });

        Route::bind('openRequisition', function (string $value) {
            return Requisition::whereOpen()
                ->findOrFail($value);
        });
    }

    protected function mapRoutes()
    {
        $routeGroups = $this->getRouteGroups();

        foreach ($routeGroups as $group) {
            $this->registerRouteGroup(
                $group['path'],
                $group['middleware'],
                $group['prefix']
            );
        }
    }

    protected function getRouteGroups(): array
    {
        $routeBase = $this->modulePath . 'Routes';

        return [
            [
                'path' => $routeBase . '/api',
                'middleware' => 'api',
                'prefix' => 'api',
            ],
            [
                'path' => $routeBase . '/web',
                'middleware' => 'web',
                'prefix' => null,
            ],
        ];
    }

    protected function registerRouteGroup(string $basePath, string $middleware, ?string $prefix = null): void
    {
        if (!is_dir($basePath)) return;

        $files = collect(File::allFiles($basePath))
            ->filter(fn($file) => $file->getExtension() === 'php');

        foreach ($files as $file) {
            Route::middleware($middleware)
                ->prefix($prefix ?? '')
                ->group($file->getRealPath());
        }
    }
}
