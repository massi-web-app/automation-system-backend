<?php

use Modules\RolePermission\Models\DepartmentAllowedRole;
use Modules\RolePermission\Models\Role;
use Modules\RolePermission\Models\UserDepartmentRole;

return [
    'role_model' => Role::class,
    'user_department_role_model' => UserDepartmentRole::class,
    'allowed_role_model' => DepartmentAllowedRole::class,
];
