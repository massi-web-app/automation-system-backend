<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Product\Repositories\ProductAttributeValueRepository;

class SerialItemExists implements ValidationRule
{
    public function __construct(
        private ?int $productId,
        private ?int $productBatchId,
        private ProductAttributeValueRepository $repository,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->itemExists($value)) return;

        $fail('کالایی با این مشخصات یافت نشد');
    }

    private function itemExists($serial): bool
    {
        return $this->repository->where('product_id', $this->productId)
            ->where('product_batch_id', $this->productBatchId)
            ->where('serial_item_index', $serial)
            ->exists();
    }
}
