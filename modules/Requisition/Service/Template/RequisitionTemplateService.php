<?php

namespace Modules\Requisition\Service\Template;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Contracts\Template\TemplateService;
use Modules\Requisition\Repositories\Template\RequisitionTemplateRepository;

class RequisitionTemplateService implements TemplateService
{
    public function __construct(
        protected RequisitionTemplateRepository $repository
    ) {}

    public function getAll(?string $status = null): Collection
    {
        if (!is_null($status)) {
            $this->filterStatus($status);
        }

        return $this->repository->with('requisitionType')
            ->get();
    }

    public function getByType(mixed $requisitionTypeId, ?string $status = null): Collection
    {

        if (!is_null($status)) {
            $this->filterStatus($status);
        }

        return $this->repository
            ->where('requisition_type_id', $requisitionTypeId)
            ->get();
    }

    public function create(array $data): Model
    {
        return $this->repository->create($data);
    }

    public function update(Model $template, array $data): Model
    {
        return $this->repository->update($template, $data);
    }

    private function filterStatus(string $status)
    {
        if ($status == 'active') {
            $this->repository->active();
        }

        if ($status == 'inactive') {
            $this->repository->inactive();
        }
    }

    public function firstStepFrom(Model $template): Model
    {
        return $template->steps()->orderByPivot('step_order')->first();
    }

    public function find(int $id): Model|null
    {
        return $this->repository->find($id);
    }
}