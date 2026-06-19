<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductInventoryResource extends JsonResource
{

    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'title' => $this->title,
            'min_stock_alert' => $this->min_stock_alert,
            'total_quantity' => $this->total_quantity,
            'category' => new ProductCategoryResource($this->whenLoaded('category')),
            'batches' => $this->whenLoaded('batches', function () {
                return $this->batches->map(
                    fn($batch) => new ProductBatchResource(
                        $batch,
                        $this->productAttributes
                    )
                );
            }),
            'base_units' => ProductUnitResource::collection($this->whenLoaded('baseProductUnit')),
        ];
    }
}
