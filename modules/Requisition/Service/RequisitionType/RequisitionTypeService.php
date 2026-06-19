<?php

namespace Modules\Requisition\Service\RequisitionType;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Modules\Requisition\Models\RequisitionType;
use Modules\Requisition\Repositories\RequisitionType\RequisitionTypeRepository;

class RequisitionTypeService
{
    public function __construct(
        protected RequisitionTypeRepository $repository
    ) {}

    public function list(): Collection
    {
        return $this->repository->orderBy('id', 'desc')->get();
    }

    public function create(array $data): Model
    {
        return $this->repository->create($data);
    }

    public function update(RequisitionType $requisitionType, mixed $dataUpdateValidated): void
    {
        $this->repository->update($requisitionType, $dataUpdateValidated);
    }

    public function getByAccessibleTemplate(): Collection
    {
        return $this->repository
            ->hasAccessibleTemplatesFor(Auth::user())
            ->latest()
            ->get();
    }

    public function getWithTemplate(): Collection
    {
        return $this->repository
            ->with('templates')
            ->orderByDesc('id')
            ->get();
    }
}
