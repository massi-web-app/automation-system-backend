<?php

namespace Modules\RolePermission\Validation;

use Modules\RolePermission\Models\Role;
use Illuminate\Contracts\Validation\Validator;

class ValidateUsedInStep
{

    public function __construct(
        protected Role $role
    ) {}

    public function __invoke(Validator $validator)
    {
        if ($this->usedInSteps()) {
            $validator->errors()->add('role', $this->getMessage());
        }
    }

    private function usedInSteps(): bool
    {
        return $this->role->steps()->exists();
    }

    private function getMessage()
    {
        return "نقش مورد نظر در مراحل درخواست استفاده شده است";
    }
}
