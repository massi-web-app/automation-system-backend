<?php

namespace Modules\Requisition\Service\RequisitionAccess;

use Modules\Requisition\Repositories\RequisitionAccess\RequisitionAccessRepository;
use Modules\RolePermission\Models\UserDepartmentRole;

class RequisitionAccessService
{
    public function __construct(
        protected RequisitionAccessRepository $repository,
    ) {}

    public function isAccessValidFor($user): bool
    {
        return $this->repository->availableTo($user)->exists();
    }

    public function isAccessValidByTemplateOrType(int $templateId, int $requisitionTypeId, UserDepartmentRole $userDepRole)
    {

        return $this->repository
            ->validAccessibleTo($userDepRole->user_id, $userDepRole->role_id, $userDepRole->department_id)
            ->whereResource($templateId, $requisitionTypeId)
            ->exists();
    }
}
