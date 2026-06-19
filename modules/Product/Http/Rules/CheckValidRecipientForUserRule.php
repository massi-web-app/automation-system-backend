<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Core\Interfaces\Role\RolePermissionGatewayInterface;
use Modules\Product\Models\Receipt;

class CheckValidRecipientForUserRule implements ValidationRule
{


    public function __construct(protected Receipt|null $receipt)
    {

    }


    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        $rolePermissionGateway = app(RolePermissionGatewayInterface::class);
        if ($this->receipt->recipient_type === Receipt::RECIPIENT_TYPE_COLLEAGUE) {
            if ($this->receipt->recipient_id !== auth()->user()->colleague->id) {
                $fail("شما مجاز به امضا رسید نیستید");
                return;
            }
        }

        if ($this->receipt->recipient_type === Receipt::RECIPIENT_TYPE_DEPARTMENT) {
            $departmentTheUser = $rolePermissionGateway->getUserDepartmentByIdUser(auth()->user()->id)->pluck('department_id', 'department_id')->toArray();
            if (!in_array($this->receipt->recipient_id, $departmentTheUser) || $this->receipt->signer_user_id !== auth()->user()->colleague->id) {
                $fail("شما مجاز به امضا رسید نیستید.");
            }
        }


    }
}
