<?php

namespace Modules\Product\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Modules\Product\Repositories\ProductCompositionRepository;

class SerialItemNotInComposition implements ValidationRule
{
    public function __construct(
        private ?int $productId,
        private ?int $productBatchId,
        private ProductCompositionRepository $repository,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->itemNotExists($value)) return;

        $fail('برای کالای مورد نظر، تاریخچه الحاق کالا وجود دارد');
    }

    private function itemNotExists($serial): bool
    {
        return !$this->repository
            ->whereProductIndexItem($serial, $this->productId, $this->productBatchId)
            ->exists();
    }
}
