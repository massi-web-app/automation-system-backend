<?php

namespace Modules\SimCharge\Services;

use Modules\SimCharge\Repositories\AssignmentRepository;

class AssignmentService
{
    public function __construct(
        protected AssignmentRepository $repository,
    ) {}

    public function simChargeRelatedToUser(int $simChargeId, int $userId): bool
    {
        return $this->repository->whereSimCharge($simChargeId)
            ->whereRelatedToUser($userId)
            ->exists();
    }
}
