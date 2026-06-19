<?php

namespace Modules\Product\Services\ReceiptService;

use Illuminate\Support\Collection;
use Modules\Department\Models\Department;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductAttributeValue;
use Modules\Product\Models\ProductBatch;
use Modules\Product\Models\Receipt;
use Modules\Product\Models\ReceiptItem;
use Modules\User\Models\User;

class ReceiptValidationService
{
    /**
     * @throws \Exception
     */
    public function validateItemsAvailability(Collection $items): bool
    {
        foreach ($items as $item) {
            $this->validateSingleItem($item);
        }

        return true;
    }

    private function validateSingleItem($item): void
    {
        // Check product exists
        $product = Product::find($item->productId);
        if (!$product) {
            throw new \Exception("Product with ID {$item->productId} not found");
        }

        // Check batch exists
        $batch = ProductBatch::find($item->productBatchId);
        if (!$batch) {
            throw new \Exception("Batch with ID {$item->productBatchId} not found");
        }

        // Check batch belongs to product
        if ($batch->product_id !== $item->productId) {
            throw new \Exception("Batch does not belong to the specified product");
        }

        // Check quantity availability
        if ($item->serialItemIndex) {
            // For serial items, check if not already allocated
            $this->validateSerialItem($item);
        } else {
            // For non-serial items, check quantity
            $this->validateQuantityAvailability($product, $batch, $item->quantity);
        }
    }

    private function validateSerialItem($item): void
    {
        // Check if serial item exists
        $serialExists = ProductAttributeValue::where('product_id', $item->productId)
            ->where('serial_item_index', $item->serialItemIndex)
            ->exists();

        if (!$serialExists) {
            throw new \Exception("Serial item with index {$item->serialItemIndex} not found");
        }

        // Check if not already in another pending/signed receipt
        $alreadyInReceipt = ReceiptItem::query()->whereHas('receipt', function ($query) {
            $query->whereIn('status', ['pending', 'signed']);
        })
            ->where('product_id', $item->productId)
            ->where('serial_item_index', $item->serialItemIndex)
            ->exists();

        if ($alreadyInReceipt) {
            throw new \Exception("Serial item {$item->serialItemIndex} is already allocated");
        }
    }

    private function validateQuantityAvailability(Product $product, ProductBatch $batch, int $requestedQuantity): void
    {
        // Calculate allocated quantity in pending/signed receipts
        $allocatedQuantity = ReceiptItem::whereHas('receipt', function ($query) {
            $query->whereIn('status', ['pending', 'signed']);
        })
            ->where('product_id', $product->id)
            ->where('product_batch_id', $batch->id)
            ->whereNull('serial_item_index')
            ->sum('quantity');

        $availableQuantity = $batch->batch_quantity - $allocatedQuantity;

        if ($requestedQuantity > $availableQuantity) {
            throw new \Exception(
                "Insufficient quantity. Requested: {$requestedQuantity}, Available: {$availableQuantity}"
            );
        }
    }

    /**
     * Validate recipient
     */
    public function validateRecipient(string $type, int $id): bool
    {
        if ($type === 'user') {
            return User::where('id', $id)->exists();
        } elseif ($type === 'department') {
            return Department::where('id', $id)->exists();
        }

        throw new \Exception("Invalid recipient type: {$type}");
    }



}
