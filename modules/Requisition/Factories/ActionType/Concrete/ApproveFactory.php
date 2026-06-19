<?php

namespace Modules\Requisition\Factories\ActionType\Concrete;

use Modules\Requisition\Contracts\ActionType\ActionCodeFactory;
use Modules\Requisition\Contracts\ActionType\ActionProcess;
use Modules\Requisition\Service\ActionType\ApproveService;

class ApproveFactory implements ActionCodeFactory
{

     public function createCodeService(): ActionProcess
     {
          return app(ApproveService::class);
     }
}
