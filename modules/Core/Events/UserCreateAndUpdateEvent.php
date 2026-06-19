<?php

namespace Modules\Core\Events;

use Modules\Core\DTOs\UserDepartmentRoleDTO;
use Illuminate\Foundation\Events\Dispatchable;

class UserCreateAndUpdateEvent
{
    use Dispatchable;

    public function __construct(
        public UserDepartmentRoleDTO $data
    ) {}
}
