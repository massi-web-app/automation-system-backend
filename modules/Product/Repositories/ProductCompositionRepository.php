<?php

namespace Modules\Product\Repositories;

use Illuminate\Support\Collection;
use Modules\Product\Models\ProductComposition;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Modules\Product\Contracts\RecipientRepositories\ProductCompositionRepositoryInterface;

class ProductCompositionRepository extends AbstractRepository implements ProductCompositionRepositoryInterface
{
    public function __construct(ProductComposition $composition)
    {
        parent::__construct($composition);
    }

    public function orWhereProductAndIndexIn(array $items): static
    {
        $this->query->where(
            function ($query) use ($items) {
                foreach ($items as $item) {
                    $query->orWhere(
                        fn($query) =>
                        $query->where('child_product_id', $item['child_product_id'])
                            ->where('child_index_id', $item['child_index_id'])
                    );
                }
            }
        );

        return $this;
    }

    public function assemble(): static
    {
        $this->query->assemble();
        return $this;
    }

    public function dissemble(): static
    {
        $this->query->dissemble();
        return $this;
    }

    public function parentProductIndex(int $productId, int $indexId): static
    {
        $this->query->where('parent_product_id', $productId)
            ->where('parent_index_id', $indexId);

        return $this;
    }

    public function childProductIndex(int $productId, int $indexId): static
    {
        $this->query->where('child_product_id', $productId)
            ->where('child_index_id', $indexId);

        return $this;
    }

    public function getUniqueBy(): array
    {
        return [
            'parent_product_id',
            'parent_index_id',
            'child_product_id',
            'child_index_id',
            'date_out'
        ];
    }

    public function statusFilter(?string $filter = null): static
    {
        $this->query->statusFilter($filter);
        return $this;
    }

    public function withChildProductAttribute(): static
    {
        $this->query->withChildProductAttribute();
        return $this;
    }

    public function withParentProductAttribute(): static
    {
        $this->with([
            'parentAttributeValues:id,product_attribute_id,serial_item_index,value',
            'parentAttributeValues.attribute:id,name,is_selectable',
            'parentAttributeValues.selectedOption:id,name',
            'parentAttributeValues.attributeType',
        ]);
        return $this;
    }

    public function withParentProduct()
    {
        $this->with('parentProduct');

        return $this;
    }

    public function getCompositionHierarchy(int $productId, ?int $serialIndex): array
    {
        $hierarchy = [
            'product_id' => $productId,
            'serial_index' => $serialIndex,
            'parents' => [],
            'children' => []
        ];

        // Get all parents recursively
        $hierarchy['parents'] = $this->getParentsRecursive($productId, $serialIndex);

        // Get all children recursively
        $hierarchy['children'] = $this->getChildrenRecursive($productId, $serialIndex);

        return $hierarchy;
    }

    public function getParentProducts(int $productId, ?int $serialIndex): Collection
    {
        $query = ProductComposition::where('child_product_id', $productId)
            ->with('parentProduct');

        if ($serialIndex !== null) {
            $query->where('child_index_id', $serialIndex);
        }

        return $query->get();
    }

    public function getChildProducts(int $productId, ?int $serialIndex): Collection
    {
        $query = ProductComposition::where('parent_product_id', $productId)
            ->with('childProduct');

        if ($serialIndex !== null) {
            $query->where('parent_index_id', $serialIndex);
        }

        return $query->get();
    }

    private function getParentsRecursive(int $productId, ?int $serialIndex, array $visited = []): array
    {
        $key = $productId . '_' . $serialIndex;
        if (in_array($key, $visited)) {
            return [];
        }

        $visited[] = $key;
        $parents = [];
        $directParents = $this->getParentProducts($productId, $serialIndex);

        foreach ($directParents as $parent) {
            $parentData = [
                'product_id' => $parent->parent_product_id,
                'serial_index' => $parent->parent_index_id,
                'product' => $parent->parentProduct,
                'parents' => $this->getParentsRecursive(
                    $parent->parent_product_id,
                    $parent->parent_index_id,
                    $visited
                )
            ];
            $parents[] = $parentData;
        }

        return $parents;
    }

    private function getChildrenRecursive(int $productId, ?int $serialIndex, array $visited = []): array
    {
        $key = $productId . '_' . $serialIndex;
        if (in_array($key, $visited)) {
            return [];
        }

        $visited[] = $key;
        $children = [];
        $directChildren = $this->getChildProducts($productId, $serialIndex);

        foreach ($directChildren as $child) {
            $childData = [
                'product_id' => $child->child_product_id,
                'serial_index' => $child->child_index_id,
                'product' => $child->childProduct,
                'children' => $this->getChildrenRecursive(
                    $child->child_product_id,
                    $child->child_index_id,
                    $visited
                )
            ];
            $children[] = $childData;
        }

        return $children;
    }

    public function whereProductIndexItem($index, $productId, $batchId): static
    {
        $this->query->where(
            fn($query) => $query
                ->where(
                    fn($query) => $query
                        ->where('parent_index_id', $index)
                        ->where('parent_product_id', $productId)
                        ->where('parent_product_batch_id', $batchId)
                )
                ->orWhere(
                    fn($query) => $query
                        ->where('child_index_id', $index)
                        ->where('child_product_id', $productId)
                        ->where('child_product_batch_id', $batchId)
                )
        );

        return $this;
    }

    public function orWhereProductIndexItem($index, $productId, $batchId): static
    {

        $this->query->orWhere(
            fn($query) => $query
                ->where(
                    fn($query) => $query
                        ->where('parent_index_id', $index)
                        ->where('parent_product_id', $productId)
                        ->where('parent_product_batch_id', $batchId)
                )
                ->orWhere(
                    fn($query) => $query
                        ->where('child_index_id', $index)
                        ->where('child_product_id', $productId)
                        ->where('child_product_batch_id', $batchId)
                )
        );

        return $this;
    }

    public function whereNotExit()
    {
        $this->query->whereNull('date_out');
        return $this;
    }

    public function count(): int
    {
        $result = $this->query->count();
        $this->newQuery();
        return $result;
    }

    public function whereFromAttributeValues(EloquentCollection $attributeValues)
    {
        $this->query->where(function ($query) use ($attributeValues) {

            foreach ($attributeValues as $attributeValue) {
                $query->orWhere(
                    fn($query) => $query
                        ->where(
                            fn($query) => $query
                                ->where('parent_index_id', $attributeValue->serial_item_index)
                                ->where('parent_product_id', $attributeValue->product_id)
                                ->where('parent_product_batch_id', $attributeValue->product_batch_id)
                        )
                        ->orWhere(
                            fn($query) => $query
                                ->where('child_index_id', $attributeValue->serial_item_index)
                                ->where('child_product_id', $attributeValue->product_id)
                                ->where('child_product_batch_id', $attributeValue->product_batch_id)
                        )
                );
            }
        });

        return $this;
    }
}
