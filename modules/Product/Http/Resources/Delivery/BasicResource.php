<?php

namespace Modules\Product\Http\Resources\Delivery;

use Illuminate\Http\Resources\Json\JsonResource;

class BasicResource extends JsonResource
{
     public function toArray($request): array
     {
          return [

               'id' => $this->id,

               'requisition_id' => $this->requisition_id,

               'delivered_to' => $this->whenLoaded('deliveredTo', [
                    'id' => $this->deliveredTo->id,
                    'full_name' => $this->deliveredTo->colleague?->full_name,
               ]),

               'delivered_by' => $this->delivered_to,
               'delivered_at' => $this->delivered_at,
               'receipt_number' => $this->receipt_number,
          ];
     }
}
