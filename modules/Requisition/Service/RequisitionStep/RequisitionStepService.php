<?php

namespace Modules\Requisition\Service\RequisitionStep;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyDecider;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyApprover;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyValidator;
use Modules\Requisition\Service\AssignmentStrategy\AssignmentStrategyService;
use Modules\Requisition\Repositories\RequisitionStep\RequisitionStepRepository;

class RequisitionStepService
{
    public function __construct(
        protected RequisitionStepRepository $repository,
        protected AssignmentStrategyService $strategyService,
    ) {}

    public function getAll()
    {
        return $this->repository->with(['strategy', 'approver'])->get();
    }

    public function getValidatorService(int $strategyId): StrategyValidator
    {
        $strategyType = $this->strategyService->getStrategyType($strategyId);

        return $this->strategyService->createValidatorService($strategyType);
    }

    public function getApproverService(int $strategyId): StrategyApprover
    {
        $strategyType = $this->strategyService->getStrategyType($strategyId);
        return $this->strategyService->createApproverService($strategyType);
    }

    public function getDeciderService(int $strategyId): StrategyDecider
    {
        $strategyType = $this->strategyService->getStrategyType($strategyId);
        return $this->strategyService->createDeciderService($strategyType);
    }

    public function storeAndAttach(array $data, int $templateId, array $attributes)
    {
        DB::beginTransaction();

        $requisitionStep = $this->create($data);

        $requisitionStep->templates()
            ->attach($templateId, $attributes);

        DB::commit();
    }

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function getWithApprover(array|Collection $stepIds)
    {
        return $this->repository->whereInStep($stepIds)
            ->with('approver')
            ->get();
    }

    public function findRelatedStepFor(Collection $steps, $userId, $roleIds): ?Model
    {
        return $steps->last(function ($step) use ($userId, $roleIds): bool {
            if ($step->approver_type == 'user') {
                return $step->approver_id == $userId;
            }

            return in_array($step->approver_id, $roleIds);
        });
    }
}
