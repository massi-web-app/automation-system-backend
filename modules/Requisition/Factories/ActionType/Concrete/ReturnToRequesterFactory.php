<?php

namespace Modules\Requisition\Factories\ActionType\Concrete;

use Modules\Requisition\Contracts\ActionType\ActionProcess;
use Modules\Requisition\Contracts\ActionType\ActionCodeFactory;
use Modules\Requisition\Service\ActionType\ReturnToRequesterService;

class ReturnToRequesterFactory implements ActionCodeFactory
{

     public function createCodeService(): ActionProcess
     {
          return app(ReturnToRequesterService::class);
     }
}
