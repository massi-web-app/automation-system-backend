<?php

namespace Modules\Requisition\Contracts\AssignmentStrategy;


interface StrategyFactory
{
     public function createValidator(): StrategyValidator;
     public function createApprover(): StrategyApprover;
     public function createDecider(): StrategyDecider;
}
