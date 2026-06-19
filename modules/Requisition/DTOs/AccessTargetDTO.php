<?php

namespace Modules\Requisition\DTOs;

use Modules\Core\DTOs\AbstractDTO;

class AccessTargetDTO extends AbstractDTO
{

     public function __construct(
          public readonly string $type,
          public readonly ?int $id = null,
     ) {}


     public function isTypeAll(): bool
     {
          return $this->type === 'all';
     }
}
