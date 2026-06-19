<?php

namespace Modules\RolePermission\Validation;

use Illuminate\Contracts\Validation\Validator;
use Modules\RolePermission\Enums\SystemRole;

class ValidateSystemRoles
{

    public function __construct(
        protected string $roleName
    ) {}

    public function __invoke(Validator $validator)
    {
        if ($this->isSystemRole()) {
            $validator->errors()->add('role', $this->getMessage());
        }
    }

    private function isSystemRole(): bool
    {
        return in_array($this->roleName, SystemRole::idWithLabels());
    }

    private function getMessage()
    {
        return trans('The system roles cannot be modified or deleted');
    }
}
