<?php

namespace Modules\RolePermission\Validation;

use Modules\RolePermission\Models\Role;
use Illuminate\Contracts\Validation\Validator;

class ValidateUsedInUserDepartmentRole
{

    public function __construct(
        protected Role $role
    ) {}

    public function __invoke(Validator $validator)
    {
        if ($this->usedInUserDepartment()) {
            $validator->errors()->add('role', $this->getMessage());
        }
    }

    private function usedInUserDepartment(): bool
    {
        return $this->role->userDepartmentRoles()->exists();
    }

    private function getMessage()
    {
        return "نقش مورد نظر به کاربری اختصاص داده شده است.";
    }
}
