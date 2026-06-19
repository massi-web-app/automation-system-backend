<?php

namespace Modules\Requisition\DTOs;

use Modules\Core\DTOs\AbstractDTO;

class DeciderDTO extends AbstractDTO
{

     public function __construct(
          public readonly string $deciderType,
          public readonly ?int $deciderId,
     ) {}

     public function isUserDecider(): bool
     {
          return $this->deciderType === 'user';
     }

     public function isRoleDecider(): bool
     {
          return $this->deciderType === 'role';
     }
}
