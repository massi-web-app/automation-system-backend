<?php

namespace Modules\Requisition\Service\ActionType;

use Illuminate\Support\Collection;
use Modules\Requisition\Factories\ActionType\ActionCodeFactory;
use Modules\Requisition\Repositories\ActionType\ActionTypeRepository;

class ActionTypeService
{
    public function __construct(
        protected ActionTypeRepository $repository,
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->get();
    }

    public function resolveFactory(string $code)
    {
        return ActionCodeFactory::resolve($code);
    }
}
