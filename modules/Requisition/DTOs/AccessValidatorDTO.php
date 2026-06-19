<?php

namespace Modules\Requisition\DTOs;

use Modules\Core\DTOs\AbstractDTO;

class AccessValidatorDTO extends AbstractDTO
{

     public function __construct(
          public readonly AccessResourceDTO $resource,
          public readonly AccessTargetDTO $target,
     ) {}

     public function isTemplate(): bool
     {
          return $this->resource->isTemplate();
     }

     public function isRequisitionType(): bool
     {
          return $this->resource->isRequisitionType();
     }

     public function isAllTarget(): bool
     {
          return $this->target->isTypeAll();
     }
}
