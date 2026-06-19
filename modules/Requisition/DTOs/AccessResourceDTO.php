<?php

namespace Modules\Requisition\DTOs;

use Modules\Core\DTOs\AbstractDTO;

class AccessResourceDTO extends AbstractDTO
{

     public function __construct(
          public readonly string $type,
          public readonly int $id,
     ) {}


     public function isTemplate(): bool
     {
          return $this->type === 'requisition_template';
     }

     public function isRequisitionType(): bool
     {
          return $this->type === 'requisition_type';
     }
}
