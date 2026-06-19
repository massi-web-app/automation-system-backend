<?php

namespace Modules\User\Providers;


use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class UserRouteServiceProvider extends ServiceProvider
{
    protected array $apiVersions = [
        'user_v1' => 'user_v1/user_api_v1.php',
        'colleague_v1' => 'colleague_v1/colleague_api_v1.php',
        'auth_v1' => 'auth_v1/auth_api_v1.php',
    ];

    public function boot(): void
    {
        foreach ($this->apiVersions as $version => $file) {
            $this->loadApiRoutes($version, $file);
        }

        $this->loadWebRoutes();
    }

    protected function loadApiRoutes(string $version, string $filename): void
    {
        $path = __DIR__ . "/../Routes/{$filename}";

        if (file_exists($path)) {
            Route::middleware('api')
                ->prefix("api/{$version}")
                ->group($path);
        }
    }

    protected function loadWebRoutes(): void
    {
        $path = __DIR__ . '/../Routes/web.php';

        if (file_exists($path)) {
            Route::middleware('web')
                ->group($path);
        }
    }

}
