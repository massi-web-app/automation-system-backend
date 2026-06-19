<?php

namespace Modules\Requisition\Contracts\AssignmentStrategy;

use Illuminate\Database\Eloquent\Model;

interface StrategyApprover
{
     public function getValidApprovers(): array;
     public function getType(): string;
}
