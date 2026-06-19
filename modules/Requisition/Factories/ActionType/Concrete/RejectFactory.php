<?php

namespace Modules\Requisition\Factories\ActionType\Concrete;

use Modules\Requisition\Service\ActionType\RejectService;
use Modules\Requisition\Contracts\ActionType\ActionProcess;
use Modules\Requisition\Contracts\ActionType\ActionCodeFactory;

class RejectFactory implements ActionCodeFactory
{
     public function createCodeService(): ActionProcess
     {
          return app(RejectService::class);
     }
}
