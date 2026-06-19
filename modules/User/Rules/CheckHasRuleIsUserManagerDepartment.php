<?php

namespace Modules\User\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;

class CheckHasRuleIsUserManagerDepartment implements ValidationRule
{

    public function __construct(protected ?int $departmentId, protected ?int $managerId)
    {

    }


    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        if (empty($this->departmentId)) {
            $fail("لطفا دپارتمان خودرا به طور معتبر وارد کنید.");
            return;
        }
        $localRolePermissionGateway = resolve(RolePermissionGatewayInterface::class);

        $resultCheckIsValidRoleForFirstUser =
            $localRolePermissionGateway->validationCreateFirstNewUserForTheDepartment($this->departmentId, $value, $this->managerId);

        if ($resultCheckIsValidRoleForFirstUser['status'] !== true) {
            $fail($resultCheckIsValidRoleForFirstUser['message']);
        }


    }
}
