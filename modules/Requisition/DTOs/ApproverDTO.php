<?php

namespace Modules\Requisition\DTOs;

use Modules\Core\DTOs\AbstractDTO;

class ApproverDTO extends AbstractDTO
{

     public function __construct(
          public readonly string $approverType,
          public readonly int $approverId,
     ) {}
}
