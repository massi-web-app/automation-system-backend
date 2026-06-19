<?php

namespace Modules\Product\Http\Controllers\ProductInventory;

use Illuminate\Http\Request;
use Modules\Core\Controllers\BaseController;
use Modules\Product\Services\ProductInventoryService\ProductMovementService;

class ProductMovementController extends BaseController
{


    public function __construct(private readonly ProductMovementService $productMovementService)
    {

    }

    public function history(Request $request, int $productId)
    {
        $validated = $request->validate([
            'product_batch_id' => "required|exists:product_batches,id",
            'serial_item_index' => "required|max:100",
        ]);


        $movements = $this->productMovementService->getProductMovementHistory($productId,
            $validated['product_batch_id'],
            $validated['serial_item_index'] ?? null);

        return $this->success([
            'histories' => $movements,
        ]);

    }

}
