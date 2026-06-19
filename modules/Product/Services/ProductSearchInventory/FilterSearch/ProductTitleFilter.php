<?php

namespace Modules\Product\Services\ProductSearchInventory\FilterSearch;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Modules\Product\Contracts\Search\SearchFilterInterface;

class ProductTitleFilter implements SearchFilterInterface
{

    public function apply(Builder $query, Request $request): Builder
    {
        return $query->where('products.title', 'LIKE', '%' . $request->search . '%');
    }

    public function handles(): array
    {
        return ['search'];
    }
}
