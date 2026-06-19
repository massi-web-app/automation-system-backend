<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ProductCompositionRule implements ValidationRule
{

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        dd($value);

    }
}
