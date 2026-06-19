<?php

namespace Modules\Requisition\Factories\ActionType\Concrete;

use Modules\Requisition\Service\ActionType\ReturnService;
use Modules\Requisition\Contracts\ActionType\ActionProcess;
use Modules\Requisition\Contracts\ActionType\ActionCodeFactory;

class ReturnFactory implements ActionCodeFactory
{

     public function createCodeService(): ActionProcess
     {
          return app(ReturnService::class);
     }
}
