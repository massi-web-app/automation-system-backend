<?php

namespace Modules\Product\Services\ProductSearchInventory\FilterSearch;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Modules\Product\Models\ProductCategory;
use Modules\Product\Contracts\Search\SearchFilterInterface;

class ProductCategoryFilter implements SearchFilterInterface
{

    public function apply(Builder $query, Request $request): Builder
    {
        $categoryId = $request->category_id;

        $category = ProductCategory::whereKey($categoryId)->with('children')->first();

        $categoryIds = $category->descendantAndSelfIds();

        return $query->whereIn('product_category_id', $categoryIds);
    }

    public function handles(): array
    {
        return ['category_id'];
    }
}
