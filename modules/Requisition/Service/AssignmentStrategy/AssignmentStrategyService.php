<?php

namespace Modules\Requisition\Service\AssignmentStrategy;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyDecider;
use Modules\Requisition\Factories\AssignmentStrategy\StrategyFactory;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyApprover;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyValidator;
use Modules\Requisition\Repositories\Strategy\AssignmentStrategyRepository;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyFactory as StrategyFactoryInterface;

class AssignmentStrategyService
{
    public function __construct(
        protected AssignmentStrategyRepository $repository
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->get();
    }

    public function find($id): Model|null
    {
        return $this->repository->find($id);
    }

    public function getStrategyType(int $strategyId): ?string
    {
        return optional($this->repository->find($strategyId))
            ->code;
    }

    public static function createValidatorService(string $type): StrategyValidator
    {
        return (self::resolveFactory($type))
            ->createValidator();
    }

    public static function createApproverService(string $type): StrategyApprover
    {
        return (self::resolveFactory($type))
            ->createApprover();
    }

    public static function createDeciderService(string $type): StrategyDecider
    {
        return (self::resolveFactory($type))
            ->createDecider();
    }

    private static function resolveFactory(string $type): StrategyFactoryInterface
    {
        return StrategyFactory::resolve($type);
    }
}
