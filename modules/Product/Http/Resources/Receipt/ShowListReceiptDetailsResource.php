<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Models\Receipt;

class ShowListReceiptDetailsResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'receipt' => new ReceiptInboxUserResource($this),
            'items' => GroupedReceiptItemResource::collection($this->getGroupedItems())
        ];

    }


    private function getGroupedItems()
    {
        return $this->items
            ->filter(function ($item) {
                return $item->quantity > 0;
            })
            ->groupBy(function ($item) {
                return "{$item->product_id}_{$item->product_batch_id}";
            })
            ->values();
    }

}
