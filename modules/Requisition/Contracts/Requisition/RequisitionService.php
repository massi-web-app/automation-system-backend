<?php

namespace Modules\Requisition\Contracts\Requisition;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface RequisitionService
{
     public function getAll(): LengthAwarePaginator;
     public function getAllowedFlowBackFor(Model $requisition): Collection;
     public function getInvolveFor(Model $user, string $filter): Collection;
     public function existsUserRequisition(int $requisitionId, int $userId): bool;
     public function getWithFilter(array $filters): LengthAwarePaginator;
}
