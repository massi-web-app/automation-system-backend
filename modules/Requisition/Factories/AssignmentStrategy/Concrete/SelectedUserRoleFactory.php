<?php

namespace Modules\Requisition\Factories\AssignmentStrategy\Concrete;

use Modules\Requisition\Contracts\AssignmentStrategy\StrategyDecider;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyFactory;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyApprover;
use Modules\Requisition\Contracts\AssignmentStrategy\StrategyValidator;
use Modules\Requisition\Service\AssignmentStrategy\SelectedUserRole\DeciderService;
use Modules\Requisition\Service\AssignmentStrategy\SelectedUserRole\ApproverService;
use Modules\Requisition\Service\AssignmentStrategy\SelectedUserRole\ValidatorService;


class SelectedUserRoleFactory implements StrategyFactory
{

     public function createValidator(): StrategyValidator
     {
          return app(ValidatorService::class);
     }

     public function createApprover(): StrategyApprover
     {
          return app(ApproverService::class);
     }

     public function createDecider(): StrategyDecider
     {
          return app(DeciderService::class);
     }
}
