<?php

namespace Modules\Product\Services\ProductSearchInventory\FilterSearch;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Modules\Product\Contracts\Search\SearchFilterInterface;

class LowStockFilter implements SearchFilterInterface
{

    public function apply(Builder $query, Request $request): Builder
    {
        return $request->low_stock ?
            $query->whereRaw('products.total_quantity <= products.min_stock_alert') :
            $query;
    }

    public function handles(): array
    {
        return ['low_stock'];
    }
}
