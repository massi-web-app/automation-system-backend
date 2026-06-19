<?php

namespace Modules\Product\Http\Controllers\ProductInventory;

use Illuminate\Http\Request;
use Modules\Core\Controllers\BaseController;
use Modules\Product\DTOs\ProductPlacementOfGoodsDTO;
use Modules\Product\Http\Requests\Product\ListProductInventoryRequest;
use Modules\Product\Http\Requests\Product\ShowPlacementOfGoodsProductsRequest;
use Modules\Product\Http\Resources\ProductInventoryResource;
use Modules\Product\Http\Resources\ProductPlacementOfGoodsResource;
use Modules\Product\Services\ProductInventoryService\ProductInventoryService;
use Throwable;

class ProductInventoryController extends BaseController
{

    public function __construct(protected ProductInventoryService $productInventoryService)
    {
    }


    public function list(ListProductInventoryRequest $request)
    {
        $listOfProducts = $this->productInventoryService->listInventory($request);

        return $this->paginatedResource(ProductInventoryResource::collection($listOfProducts), 'show product of list');
    }


    public function placementOfGoods(ShowPlacementOfGoodsProductsRequest $request)
    {
        try {
            $listPlacementOfGoods = $this->productInventoryService->placementOfGoods($request);

            return $this->success([
                'products' => ProductPlacementOfGoodsResource::collection($listPlacementOfGoods),

            ]);

        } catch (Throwable $exception) {

            return $this->error('server has got an error', 500, [
                'success' => false,
                'message' => $exception->getMessage(),
            ]);
        }


    }


}
