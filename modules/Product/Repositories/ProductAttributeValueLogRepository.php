<?php

namespace Modules\Product\Repositories;

use Modules\Product\Models\ProductAttributeValueLog;

class ProductAttributeValueLogRepository extends AbstractRepository
{
    public function __construct(ProductAttributeValueLog $attributeValueLog)
    {
        parent::__construct($attributeValueLog);
    }

    public function whereReceipt(int $receiptId): static
    {
        $this->query->where('receipt_id', $receiptId);
        return $this;
    }

    public function withAttributeValue(): static
    {
        $this->query->with('attributeValue');
        return $this;
    }
}
