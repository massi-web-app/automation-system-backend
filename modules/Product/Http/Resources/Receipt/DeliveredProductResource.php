<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Http\Resources\ReceiptItem\BasicReceiptItemResource;

class DeliveredProductResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'receipt_number' => $this->receipt_number,
            'signed_at' => $this->signed_at,
            'items' => BasicReceiptItemResource::collection($this->whenLoaded('activePrimaryReceiptItems')),
        ];
    }
}
