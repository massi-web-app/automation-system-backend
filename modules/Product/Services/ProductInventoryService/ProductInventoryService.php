<?php

namespace Modules\Product\Services\ProductInventoryService;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Modules\Product\DTOs\ProductPlacementOfGoodsDTO;
use Modules\Product\Http\Requests\Product\ListProductInventoryRequest;
use Modules\Product\Http\Requests\Product\ShowPlacementOfGoodsProductsRequest;
use Modules\Product\Models\ProductAttribute;
use Modules\Product\Repositories\ProductAttributeOptionRepository;
use Modules\Product\Repositories\ProductAttributeValueRepository;
use Modules\Product\Repositories\ProductRepository;
use Modules\Product\Repositories\ReceiptRepository;
use Modules\Product\Services\ProductSearchInventory\Factory\ProductInventorySearchFactory;

class ProductInventoryService
{
    public function __construct(
        protected ProductAttributeOptionRepository $productAttributeOptionRepository,
        protected ProductAttribute                 $productAttributeRepository,
        protected ProductAttributeValueRepository  $productAttributeValueRepository,
        protected ProductRepository                $productRepository,
        protected ReceiptRepository                $receiptRepository,

    )
    {
    }

    public function listInventory(ListProductInventoryRequest $request): LengthAwarePaginator
    {
        $baseQuery = $this->productRepository->listProductInventory();

        

        $searchBuilder = ProductInventorySearchFactory::createSearchBuilder($baseQuery);

        $filteredQuery = $searchBuilder->applyFilters($request);

        if ($request->has('sort_by')) {
            $sortDirection = $request->get('sort_direction', 'asc');
            $filteredQuery->orderBy($request->sort_by, $sortDirection);
        } else {
            $filteredQuery->latest();
        }


        return $filteredQuery->paginate($request->per_page ?? 15);
    }


    public function placementOfGoods(ShowPlacementOfGoodsProductsRequest $request)
    {

        $product_info = $request->validated();

       return  $this->receiptRepository->showProductPlacementOfGoods($product_info);

    }

}
