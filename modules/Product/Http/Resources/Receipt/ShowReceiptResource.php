<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Http\Resources\ReceiptItem\BasicReceiptItemResource;

class ShowReceiptResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'receipt' => new ReceiptInboxUserResource($this),
            'items' => BasicReceiptItemResource::collection($this->whenLoaded('activePrimaryReceiptItems')),
        ];
    }
}
