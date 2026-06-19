<?php

namespace Modules\RolePermission\Listeners;

use Modules\RolePermission\Repositories\UserDepartmentRoles\UserDepartmentRoleRepository;

class DeleteUserRole
{

    public function __construct(
        private UserDepartmentRoleRepository $repository
    ) {}

    public function handle($event)
    {
        $this->repository->whereUser($event->userId)->forceDelete();
    }
}
