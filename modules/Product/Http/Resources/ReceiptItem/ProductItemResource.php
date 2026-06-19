<?php

namespace Modules\Product\Http\Resources\ReceiptItem;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Http\Resources\ProductAttributeValue\SummaryAttributeResource;

class ProductItemResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product_title' => $this->product->title,
            'product_batch_id' => $this->product_batch_id,
            'quantity' => !is_null($this->active_quantity)  ? $this->active_quantity : $this->quantity,
            'created_at' => $this->created_at?->getTimestampMs(),
            'attributes' => SummaryAttributeResource::collection($this->whenLoaded('batchAttributeValues'))
        ];
    }
}
