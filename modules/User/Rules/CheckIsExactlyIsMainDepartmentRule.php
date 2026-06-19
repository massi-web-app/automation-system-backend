<?php

namespace Modules\User\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;

class CheckIsExactlyIsMainDepartmentRule implements ValidationRule
{

    public function __construct(protected ?int $roleId)
    {

    }


    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_null($this->roleId)) {
            return;
        }
        $localRolePermissionGateway = resolve(RolePermissionGatewayInterface::class);

        if ($localRolePermissionGateway->checkRoleManagerSystem($this->roleId)) {
            if (!$value) {
                $fail('دقت بفرمایید شما نمیتوانید که مدیر دپارتمان جز عضو های اصلی این دپارتمان در نظر نگیرید');
            }
        }


    }
}
