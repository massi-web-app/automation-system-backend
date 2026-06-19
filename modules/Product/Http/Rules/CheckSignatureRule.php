<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Core\Interfaces\User\UserGatewayInterface;

class CheckSignatureRule implements ValidationRule
{


    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $userGateway = app(UserGatewayInterface::class);
        if (!$userGateway->IsValidSignature($value)) {
            $fail("امضا الکترونیکی معتبر نمیباشد");
        }

    }
}
