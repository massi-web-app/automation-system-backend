<?php

namespace Modules\Product\Http\Controllers\Product;

use Illuminate\Http\Request;
use Modules\Product\Models\Product;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Http\Resources\UnitResource;
use Modules\Product\Http\Requests\Product\UpdateRequest;
use Modules\Product\Http\Resources\Product\SearchResource;
use Modules\Product\Services\ProductService\ProductService;
use Modules\Product\Http\Requests\Product\ListProductsRequest;
use Modules\Product\Services\ProductService\ProductListService;
use Modules\Product\Services\ProductUnitService\ProductUnitService;


class ProductController extends BaseController
{

    public function __construct(
        protected ProductService $service,
        protected ProductListService $productService,
    ) {}

    public function list(ListProductsRequest $request)
    {
        try {
            $resultProduct = $this->productService->getPaginatedProduct($request);

            return $this->success($resultProduct, 'list of product');
        } catch (\Exception $exception) {
            return $this->error($exception->getMessage());
        }
    }

    public function search(Request $request)
    {

        $products = $this->service->search(
            $request->query('s', '')
        );

        return $this->success(
            SearchResource::collection($products),
            'list result search'
        );
    }

    public function units(ProductUnitService $unitService)
    {
        $listUnits = $unitService->list();

        return $this->success(UnitResource::collection($listUnits), 'list of units');
    }

    public function update(UpdateRequest $request, Product $product)
    {
        $product->update($request->validated());

        return $this->success(null, "update successful");
    }
}
