<?php

namespace Modules\Product\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Modules\Product\Models\ProductCategory;

class ProductCategoryRepository extends AbstractRepository
{

    public function __construct(ProductCategory $productCategory)
    {
        parent::__construct($productCategory);
    }

    public function listParent(): Collection
    {
        return ProductCategory::query()->whereNull('parent_id')
            ->with('children')
            ->get();
    }

    public function deleteWithChildren(ProductCategory $category)
    {
        foreach ($category->children as $childCategory) {
            $this->deleteWithChildren($childCategory);
        }

        $category->delete();
    }

    public function filter(array $filters): static
    {
        $this->query->filter($filters);
        return $this;
    }

    public function parentWithChild(): static
    {
        $this->query
            ->whereNull('parent_id')
            ->with('children');

        return $this;
    }
}
