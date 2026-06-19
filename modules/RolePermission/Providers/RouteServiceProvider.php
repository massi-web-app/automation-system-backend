<?php

namespace Modules\RolePermission\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Modules\RolePermission\Http\Middleware\CheckPermission;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
     protected string $modulePath = __DIR__ . '/../';

     public function boot()
     {
          parent::boot();

          $this->aliasMiddleware('check.permission', CheckPermission::class);

          $this->mapRoutes();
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
