<?php

namespace Modules\Product\Contracts\InventoryServices;

use Modules\Product\Models\ProductAllocation;
use Modules\Product\Models\Receipt;

interface InventoryServiceInterface
{
    public function checkAvailability(int $productId, int $quantity, ?int $batchId = null): bool;
    public function deductFromInventory(Receipt $receipt): void;
    public function returnToInventory(ProductAllocation $allocation): void;

}
