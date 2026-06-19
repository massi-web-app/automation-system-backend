<?php

namespace Modules\Product\Services\ProductInventoryService;

use Illuminate\Support\Collection;
use Modules\Product\Repositories\ReceiptItemRepository;

class ProductMovementService
{

    public function __construct(protected ReceiptItemRepository $receiptItemRepository)
    {

    }

    /**
     * @param int $productId
     * @param int $productBatchId
     * @param string|null $serialItemIndex
     * @return Collection
     */
    public function getProductMovementHistory(int $productId, int $productBatchId, ?string $serialItemIndex = null): Collection
    {
        return $this->receiptItemRepository->historyProduct($productId, $productBatchId, $serialItemIndex);
    }


}
