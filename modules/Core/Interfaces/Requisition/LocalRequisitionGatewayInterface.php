<?php

namespace Modules\Core\Interfaces\Requisition;

use Illuminate\Support\Collection;

interface LocalRequisitionGatewayInterface
{
    public function existsRequisitionForDepartment(int $departmentId): bool;
    public function requisitionAnalyticsFor(int $userId): Collection;
    public function flowAnalyticsFor(int $userId, array $roleIds): Collection;
}
