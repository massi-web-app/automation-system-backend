<?php

namespace Modules\Core\DTOs;

use Modules\Core\DTOs\AbstractDTO;

class UserDepartmentRoleDTO extends AbstractDTO
{

     public function __construct(
          public readonly int $userId,
          public readonly int $roleId,
          public readonly int $departmentId,
          public readonly ?int $managerId = null,
          public readonly bool $isMainDepartment = true,
     ) {}
}
