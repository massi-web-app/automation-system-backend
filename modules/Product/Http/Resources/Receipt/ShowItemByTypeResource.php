<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Models\Receipt;

class ShowItemByTypeResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'product_batch_id' => $this->product_batch_id,
            'serial_item_index' => $this->serial_item_index,
            'product_id' => $this->product->id,
            'product' => $this->product->title,
            'quantity' => !is_null($this->active_quantity)  ? $this->active_quantity : $this->quantity,
            'attributes' => ShowItemProductAttributeResource::collection($this->attributeValues),
            'signed_at' => $this->receipt->signed_at,
            'receipt_number' => $this->receipt->receipt_number,
        ];

    }

}
