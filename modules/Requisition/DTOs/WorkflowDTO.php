<?php

namespace Modules\Requisition\DTOs;

use Illuminate\Support\Collection;
use Modules\Core\DTOs\AbstractDTO;

class WorkflowDTO extends AbstractDTO
{

     public function __construct(
          public readonly Collection $previous,
          public readonly Collection $current,
          public readonly Collection $next,
     ) {}
}
