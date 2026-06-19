<?php

namespace Modules\Requisition\Repositories\RequisitionAccess;

use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Models\RequisitionAccess;
use Modules\Requisition\Repositories\AbstractRepository;

class RequisitionAccessRepository extends AbstractRepository
{

    public function __construct(RequisitionAccess $model)
    {
        parent::__construct($model);
    }

    public function availableTo(Model $user): static
    {
        $this->query->availableTo($user);
        return $this;
    }

    public function unexpiredSetting(): static
    {
        $this->query->unexpiredSetting();
        return $this;
    }

    public function validAccessibleTo(int|array $users, int|array $roles, int|array $departments): static
    {
        $this->query->validAccessibleTo($users, $roles, $departments);
        return $this;
    }

    public function whereResource(int|array $templates, int|array $requisitionTypes): static
    {
        $this->query->whereResource($templates, $requisitionTypes);
        return $this;
    }

    public function getWithRelations()
    {
        return $this->query
            ->withTarget()
            ->withResource()
            ->withSetting()
            ->get();
    }
}
