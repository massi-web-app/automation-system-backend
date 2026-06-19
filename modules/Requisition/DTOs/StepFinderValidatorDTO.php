<?php

namespace Modules\Requisition\DTOs;

use Modules\Core\DTOs\AbstractDTO;
use Modules\Requisition\DTOs\RequesterDTO;

class StepFinderValidatorDTO extends AbstractDTO
{

     public function __construct(
          public readonly RequesterDTO $requester,
          public readonly DeciderDTO $decider,
          public readonly ?DeciderDTO $nextDecider,
     ) {}
}
