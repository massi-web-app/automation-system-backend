<?php

use Modules\User\Providers\UserServiceProvider;
use Modules\User\Providers\UserRouteServiceProvider;
use Modules\Product\Providers\ProductServiceProvider;
use Modules\SimCharge\Providers\SimChargeServiceProvider;
use Modules\Department\Providers\DepartmentServiceProvider;
use Modules\Requisition\Providers\RequisitionServiceProvider;
use Modules\RolePermission\Providers\RolePermissionServiceProvider;

return [
    //Load provider Users
    UserServiceProvider::class,
    UserRouteServiceProvider::class,
    DepartmentServiceProvider::class,
    RolePermissionServiceProvider::class,
    RequisitionServiceProvider::class,
    ProductServiceProvider::class,
    SimChargeServiceProvider::class,
];
