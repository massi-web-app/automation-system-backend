<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Product\Models\Receipt;

class CheckStatusRecipientRule implements ValidationRule
{

    public function __construct(protected Receipt|null $receipt, protected $status) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->receipt->status !== $this->status) {
            $fail('این رسید در وضعیتی نمیباشد که شما امضا بفرمایید.');
        }
    }
}
