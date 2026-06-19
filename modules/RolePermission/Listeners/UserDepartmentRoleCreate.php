<?php

namespace Modules\RolePermission\Listeners;

use Illuminate\Support\Arr;
use Modules\RolePermission\Services\UserDepartmentRoleService;

class UserDepartmentRoleCreate
{

    public function __construct(
        protected UserDepartmentRoleService $service,
    ) {}

    public function handle($event)
    {
        try {
            $data = $event->data;
            $this->service->createOrUpdate($data->toArray());
        } catch (\Throwable $e) {
            $data = json_encode($data->toArray());
            throw new \Exception("Invalid data provide: `{$data}` in user-department-role listener");
        }
    }
}
