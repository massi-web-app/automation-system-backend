<?php

namespace Modules\Product\Http\Resources\ProductAttributeValue;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Http\Resources\Receipt\ReceiptSummaryResource;

class AttributeValueLogResource extends JsonResource
{
     public function toArray($request): array
     {
          return [
               'id' => $this->id,
               'old_value' => $this->old_value,
               'new_value' => $this->new_value,

               'receipt' => new ReceiptSummaryResource($this->whenLoaded('receipt')),

               'changed_by' => $this->whenLoaded(
                    'changedBy',
                    fn($user) => $user->colleague?->full_name
               ),

               'created_at' => $this->created_at_timestamp_ms
          ];
     }
}
