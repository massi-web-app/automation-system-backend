<?php

namespace Modules\Requisition\DTOs;

use Modules\Core\DTOs\AbstractDTO;
use Illuminate\Database\Eloquent\Model;

class StepDeciderDTO extends AbstractDTO
{
     public function __construct(
          public readonly Model $step,
          public readonly DeciderDTO $decider,
          public readonly Model $templateStep,
     ) {}
}
