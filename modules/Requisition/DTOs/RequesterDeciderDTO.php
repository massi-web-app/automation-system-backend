<?php

namespace Modules\Requisition\DTOs;

use Modules\Core\DTOs\AbstractDTO;
use Modules\Requisition\DTOs\RequesterDTO;

class RequesterDeciderDTO extends AbstractDTO
{

     public function __construct(
          public readonly RequesterDTO $requester,
          public readonly DeciderDTO $decider,
     ) {}
}
