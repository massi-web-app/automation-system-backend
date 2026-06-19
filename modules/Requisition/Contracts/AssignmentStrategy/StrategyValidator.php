<?php

namespace Modules\Requisition\Contracts\AssignmentStrategy;

interface StrategyValidator
{
     public function validate(array $data): array;
}
