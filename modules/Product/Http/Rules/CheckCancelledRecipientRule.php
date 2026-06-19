<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Product\Models\Receipt;

class CheckCancelledRecipientRule implements ValidationRule
{

    public function __construct(protected Receipt|null $receipt)
    {

    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->receipt->status === Receipt::STATUS_CANCELLED) {
            $fail('این درخواست قبلاً یک‌بار رد شده و امکان رد مجدد آن وجود ندارد.');
        }

    }
}
