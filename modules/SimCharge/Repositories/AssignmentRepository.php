<?php

namespace Modules\SimCharge\Repositories;

use Modules\SimCharge\Models\SimChargeAssignment;

class AssignmentRepository extends AbstractRepository
{

    public function __construct(SimChargeAssignment $assignment)
    {
        parent::__construct($assignment);
    }

    public function whereSimCharge(int $simChargeId)
    {
        $this->query->where('sim_charge_id', $simChargeId);
        return $this;
    }

    public function whereRelatedToUser(int $userId)
    {
        $this->query->where(
            fn($query) => $query
                ->orWhere('assigned_by', $userId)
                ->orWhere('assigned_to', $userId)
        );
        return $this;
    }
}