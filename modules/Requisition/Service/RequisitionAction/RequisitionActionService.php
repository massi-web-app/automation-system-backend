<?php

namespace Modules\Requisition\Service\RequisitionAction;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Contracts\ActionType\ActionProcess;
use Modules\Requisition\Repositories\RequisitionAction\RequisitionActionRepository;
use Modules\Requisition\Service\ActionType\ActionTypeService;

class RequisitionActionService
{
    public function __construct(
        protected RequisitionActionRepository $repository,
        protected ActionTypeService $actionTypeService,
    ) {}

    public function getAll(): Collection
    {
        return $this->repository
            ->with('actionType')
            ->get();
    }

    public function getWithFilter(array $filters): Collection
    {
        return $this->repository
            ->with('actionType')
            ->filter($filters)->get();
    }

    public function create(array $data): Model
    {
        return $this->repository->create($data);
    }

    public function getCodeService(int $actionId): ActionProcess
    {

        $action = $this->repository->with('actionType:id,code')
            ->where('id', $actionId)
            ->first();

        $factory = $this->actionTypeService->resolveFactory($action->code);

        return $factory->createCodeService();
    }

    public function existsStepActionForType(mixed $actionType, mixed $templateId, mixed $stepId): bool
    {
        return $this->repository->whereActionType($actionType)
            ->whereHasTemplateAndStep($templateId, $stepId)
            ->exists();
    }

    public function getTerminateId(): ?int
    {
        return $this->repository
            ->hasTerminateType()
            ->value('id');
    }
}
