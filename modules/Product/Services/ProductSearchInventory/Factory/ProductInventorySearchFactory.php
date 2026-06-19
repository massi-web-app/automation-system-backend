<?php

namespace Modules\Product\Services\ProductSearchInventory\Factory;

use Modules\Product\Services\ProductSearchInventory\Builder\ProductInventorySearchBuilder;
use Modules\Product\Services\ProductSearchInventory\FilterSearch\CreatedByUserFilter;
use Modules\Product\Services\ProductSearchInventory\FilterSearch\EntryDateRangeFilter;
use Modules\Product\Services\ProductSearchInventory\FilterSearch\LowStockFilter;
use Modules\Product\Services\ProductSearchInventory\FilterSearch\ProductAttributeFilter;
use Modules\Product\Services\ProductSearchInventory\FilterSearch\ProductCategoryFilter;
use Modules\Product\Services\ProductSearchInventory\FilterSearch\ProductTitleFilter;
use Modules\Product\Services\ProductSearchInventory\FilterSearch\ShowProductInDepartmentOrUser;

class ProductInventorySearchFactory
{
    public static function createSearchBuilder($query): ProductInventorySearchBuilder
    {
        $searchBuilder = new ProductInventorySearchBuilder($query);

        // Register all filters
        $filters = [
            new ProductTitleFilter(),
            new ProductCategoryFilter(),
            new LowStockFilter(),
            new EntryDateRangeFilter(),
            new CreatedByUserFilter(),
            new ProductAttributeFilter(),
            new ShowProductInDepartmentOrUser(),
        ];

        foreach ($filters as $filter) {
            $searchBuilder->addFilter($filter);
        }

        return $searchBuilder;
    }

}
