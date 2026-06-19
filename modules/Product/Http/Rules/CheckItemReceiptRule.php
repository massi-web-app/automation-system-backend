<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use Modules\Product\Models\Product;
use Modules\Product\Models\Receipt;

class CheckItemReceiptRule implements ValidationRule
{

    public function __construct(protected Receipt $receipt)
    {

    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        if (count($this->receipt->items) <= 0 && $value === Receipt::STATUS_PENDING) {
            $fail("این رسید حاوی آیتمی نمیباشد تازمانی که آیتم برای آن مشخص نکردید نمیتوانید آن را صادر بکنید.");
            return;
        }

        if ($this->receipt->status === Receipt::STATUS_SIGNED) {
            $fail(" این رسید امضا شده است سیستم به شما اجازه تغییر وضیعت را نمیدهد.");
        }

    }
}
