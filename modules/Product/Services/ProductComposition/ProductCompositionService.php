<?php

namespace Modules\Product\Services\ProductComposition;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Product\Models\ProductComposition;
use Modules\Product\Models\ReceiptItem;

class ProductCompositionService
{
    public function getAllParents(int $productId, ?int $serialIndex = null): Collection
    {
        $parents = new Collection();


        $query = ProductComposition::query()
            ->where('child_product_id', $productId)
            ->whereNull('date_out');

        if ($serialIndex !== null) {
            $query->where('child_index_id', $serialIndex);
        }

        $directParents = $query->get();

        foreach ($directParents as $parent) {
            $parents->push([
                'product_id' => $parent->parent_product_id,
                'serial_index' => $parent->parent_index_id,
                'relation_type' => 'parent'
            ]);

            $grandParents = $this->getAllParents(
                $parent->parent_product_id,
                $parent->parent_index_id
            );

            $parents = $parents->merge($grandParents);
        }

        return $parents->unique(function ($item) {
            return $item['product_id'] . '-' . ($item['serial_index'] ?? 'null');
        });
    }

    public function getAllChildren(int $productId, ?int $serialIndex = null): Collection
    {
        $children = new Collection();

        $query = ProductComposition::where('parent_product_id', $productId)
            ->whereNull('date_out');

        if ($serialIndex !== null) {
            $query->where('parent_index_id', $serialIndex);
        }

        $directChildren = $query->get();

        foreach ($directChildren as $child) {
            $children->push([
                'product_id' => $child->child_product_id,
                'serial_index' => $child->child_index_id,
                'child_product_batch_id' => $child->child_product_batch_id,
                'relation_type' => 'child'
            ]);

            $grandChildren = $this->getAllChildren(
                $child->child_product_id,
                $child->child_index_id
            );

            $children = $children->merge($grandChildren);
        }

        return $children->unique(function ($item) {
            return $item['product_id'] . '-' . ($item['serial_index'] ?? 'null');
        });
    }

    public function getAllRelatedProducts(int $productId, ?int $serialIndex = null, ?int $quantity = null, ?int $product_batch_id = null): Collection
    {
        $related = new Collection();

        $related->push([
            'product_id' => $productId,
            'serial_index' => $serialIndex,
            'relation_type' => 'self',
            'quantity' => $quantity,
            'product_batch_id' => $product_batch_id,
            'level' => 0
        ]);


        if (!empty($serialIndex)) {

            $parents = $this->getAllParentsWithLevel($productId, $serialIndex, $product_batch_id);
            $related = $related->merge($parents);

            $children = $this->getAllChildrenWithLevel($productId, $serialIndex, $product_batch_id);
            $related = $related->merge($children);

            $siblings = $this->getSiblings($productId, $serialIndex);
            $related = $related->merge($siblings);
        }

        return $related->unique(function ($item) {
            return $item['product_id'] . '-' . ($item['serial_index'] ?? 'null');
        });
    }

    private function getAllParentsWithLevel(int $productId, ?int $serialIndex = null, int $level = 1): Collection
    {
        $parents = new Collection();

        $query = ProductComposition::where('child_product_id', $productId)
            ->whereNull('date_out');

        if ($serialIndex !== null) {
            $query->where('child_index_id', $serialIndex);
        }

        $directParents = $query->get();

        foreach ($directParents as $parent) {
            $parents->push([
                'product_id' => $parent->parent_product_id,
                'serial_index' => $parent->parent_index_id,
                'relation_type' => 'parent',
                'product_batch_id' => $parent->parent_product_batch_id,
                'level' => -$level
            ]);

            $grandParents = $this->getAllParentsWithLevel(
                $parent->parent_product_id,
                $parent->parent_index_id,
                $level + 1
            );

            $parents = $parents->merge($grandParents);
        }

        return $parents;
    }

    private function getAllChildrenWithLevel(int $productId, ?int $serialIndex = null, int $level = 1): Collection
    {
        $children = new Collection();

        $query = ProductComposition::where('parent_product_id', $productId)
            ->whereNull('date_out');

        if ($serialIndex !== null) {
            $query->where('parent_index_id', $serialIndex);
        }

        $directChildren = $query->get();

        foreach ($directChildren as $child) {
            $children->push([
                'product_id' => $child->child_product_id,
                'serial_index' => $child->child_index_id,
                'relation_type' => 'child',
                'product_batch_id' => $child->child_product_batch_id,
                'level' => $level
            ]);

            $grandChildren = $this->getAllChildrenWithLevel(
                $child->child_product_id,
                $child->child_index_id,
                $level + 1
            );

            $children = $children->merge($grandChildren);
        }

        return $children;
    }


    public function getAllRelatedProductsSorted(int $productId, ?int $serialIndex = null, ?int $quantity = null, ?int $product_batch_id = null): Collection
    {
        $related = $this->getAllRelatedProducts($productId, $serialIndex, $quantity, $product_batch_id);


        return $related->sortBy('level')->values();
    }


    private function getSiblings(int $productId, ?int $serialIndex = null): Collection
    {
        $siblings = new Collection();

        $query = ProductComposition::where('child_product_id', $productId)
            ->whereNull('date_out');

        if ($serialIndex !== null) {
            $query->where('child_index_id', $serialIndex);
        }

        $directParents = $query->get();

        foreach ($directParents as $parent) {
            $siblingsQuery = ProductComposition::where('parent_product_id', $parent->parent_product_id)
                ->where('parent_index_id', $parent->parent_index_id)
                ->whereNull('date_out')
                ->where(function ($q) use ($productId, $serialIndex) {
                    $q->where('child_product_id', '!=', $productId)
                        ->orWhere('child_index_id', '!=', $serialIndex);
                })
                ->get();

            foreach ($siblingsQuery as $sibling) {
                $siblings->push([
                    'product_id' => $sibling->child_product_id,
                    'serial_index' => $sibling->child_index_id,
                    'relation_type' => 'sibling',
                    'product_batch_id' => $sibling->child_product_batch_id,
                    'level' => 0
                ]);
            }
        }

        return $siblings;
    }


    public function detach(ReceiptItem $receiptItem): void
    {
        ProductComposition::query()->where([
            'child_product_id' => $receiptItem->product_id,
            'child_index_id' => $receiptItem->serial_item_index,
            'child_product_batch_id' => $receiptItem->product_batch_id,
        ])->update([
            'date_out' => now()->getTimestampMs()
        ]);
    }
}
