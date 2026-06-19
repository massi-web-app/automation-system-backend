<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Product\Services\ReceiptService\ReceiptItemService;

class HasRecipient implements ValidationRule
{
    public function __construct(
        private ?int $productId,
        private ?int $productBatchId,
        private ReceiptItemService $service,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->itemNotExists($value)) return;

        $fail('کالای مورد نظر، تحویل کاربر بوده و ابتدا میبایست رسید خروج صادر شود');
    }

    private function itemNotExists($serial): bool
    {
        return !$this->service->productHasReceiver($this->productId, $this->productBatchId, $serial);
    }
}
