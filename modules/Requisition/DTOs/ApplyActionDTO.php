<?php

namespace Modules\Requisition\DTOs;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\DTOs\AbstractDTO;

class ApplyActionDTO extends AbstractDTO
{

     public function __construct(
          public readonly Model $flow,
          public readonly array $inputData,
     ) {}
}
