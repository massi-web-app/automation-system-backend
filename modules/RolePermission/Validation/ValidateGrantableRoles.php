<?php

namespace Modules\RolePermission\Validation;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Database\Eloquent\Model;

class ValidateGrantableRoles
{

    public function __construct(
        protected Model $role
    ) {}

    public function __invoke(Validator $validator): void
    {
        if ($this->isManagerSystemRole()) {
            $validator->errors()->add('role', $this->getMessage());
        }
    }

    private function isManagerSystemRole(): bool
    {
        return $this->role->isManagerSystem();
    }

    private function getMessage(): string
    {
        return 'به نقش مشخص شده دسترسی نمیتوان اضافه نمود';
    }
}
