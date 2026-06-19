<?php

namespace Modules\Requisition\DTOs;

use Modules\Core\DTOs\AbstractDTO;

class RequesterDTO extends AbstractDTO
{

     public function __construct(
          public readonly int $userId,
          public readonly int $departmentId,
          public readonly int $roleInDepartment,
          public readonly array $roles,
     ) {}
}
