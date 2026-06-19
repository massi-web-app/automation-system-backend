<?php

namespace Modules\Requisition\Providers;

use Modules\Core\Services\PermissionRegistry;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Modules\Requisition\Enums\RequisitionPermissionEnum;

class RequisitionAuthServiceProvider extends ServiceProvider
{
     public function boot()
     {
          PermissionRegistry::register(
               RequisitionPermissionEnum::class,
          );
     }
}
