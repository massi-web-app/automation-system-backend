<?php

namespace Modules\Product\Services\InventoryService;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductAllocation;
use Modules\Product\Models\ProductAttributeValue;
use Modules\Product\Models\ProductBatch;
use Modules\Product\Models\ProductComposition;
use Modules\Product\Models\ReceiptItem;

class InventoryService
{
    /**
     * Get all parent products for a given product and serial index
     */
    public function getParentProducts(int $productId, int $serialIndex): Collection
    {
        $parents = collect();
        $this->findParentsRecursively($productId, $serialIndex, $parents);

        return $parents;
    }


    /**
     * Recursively find all parent products
     */
    private function findParentsRecursively(int $productId, int $serialIndex, Collection &$parents): void
    {
        $compositions = ProductComposition::where('child_product_id', $productId)
            ->where('child_index_id', $serialIndex)
            ->whereNull('date_out') // Only active compositions
            ->get();

        foreach ($compositions as $composition) {
            // Add parent to collection
            $parentData = [
                'product_id' => $composition->parent_product_id,
                'serial_index' => $composition->parent_index_id,
                'batch_id' => $this->getBatchIdForSerialItem(
                    $composition->parent_product_id,
                    $composition->parent_index_id
                )
            ];

            // Check if not already added
            if (!$parents->contains(function ($item) use ($parentData) {
                return $item['product_id'] === $parentData['product_id']
                    && $item['serial_index'] === $parentData['serial_index'];
            })) {
                $parents->push($parentData);

                // Recursively find parents of this parent
                $this->findParentsRecursively(
                    $composition->parent_product_id,
                    $composition->parent_index_id,
                    $parents
                );
            }
        }
    }

    public function getChildProducts(int $productId, int $serialIndex): Collection
    {
        $children = collect();
        $this->findChildrenRecursively($productId, $serialIndex, $children);

        return $children;
    }

    private function findChildrenRecursively(int $productId, int $serialIndex, Collection &$children): void
    {
        $compositions = ProductComposition::where('parent_product_id', $productId)
            ->where('parent_index_id', $serialIndex)
            ->whereNull('date_out') // Only active compositions
            ->get();

        foreach ($compositions as $composition) {
            // Add child to collection
            $childData = [
                'product_id' => $composition->child_product_id,
                'serial_index' => $composition->child_index_id,
                'batch_id' => $this->getBatchIdForSerialItem(
                    $composition->child_product_id,
                    $composition->child_index_id
                )
            ];

            // Check if not already added
            if (!$children->contains(function ($item) use ($childData) {
                return $item['product_id'] === $childData['product_id']
                    && $item['serial_index'] === $childData['serial_index'];
            })) {
                $children->push($childData);

                // Recursively find children of this child
                $this->findChildrenRecursively(
                    $composition->child_product_id,
                    $composition->child_index_id,
                    $children
                );
            }
        }
    }

    private function getBatchIdForSerialItem(int $productId, int $serialIndex): ?int
    {
        $attributeValue =  ProductAttributeValue::where('product_id', $productId)
            ->where('serial_item_index', $serialIndex)
            ->first();

        return $attributeValue?->product_batch_id;
    }

    public function hasCompositions(int $productId, ?int $serialIndex = null): bool
    {
        $query = ProductComposition::where(function ($q) use ($productId, $serialIndex) {
            $q->where('parent_product_id', $productId);
            if ($serialIndex) {
                $q->where('parent_index_id', $serialIndex);
            }
        })->orWhere(function ($q) use ($productId, $serialIndex) {
            $q->where('child_product_id', $productId);
            if ($serialIndex) {
                $q->where('child_index_id', $serialIndex);
            }
        });

        return $query->exists();
    }

    public function getAvailableQuantity(int $productId, ?int $batchId = null): int
    {
        $query = ProductBatch::where('product_id', $productId);

        if ($batchId) {
            $query->where('id', $batchId);
        }

        $totalBatchQuantity = $query->sum('batch_quantity');

        // Calculate allocated quantity in pending/signed receipts
        $allocatedQuery = ReceiptItem::whereHas('receipt', function ($q) {
            $q->whereIn('status', ['pending', 'signed']);
        })->where('product_id', $productId);

        if ($batchId) {
            $allocatedQuery->where('product_batch_id', $batchId);
        }

        $allocatedQuantity = $allocatedQuery->sum('quantity');

        return $totalBatchQuantity - $allocatedQuantity;
    }


}
