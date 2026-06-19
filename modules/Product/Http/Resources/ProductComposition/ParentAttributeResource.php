<?php

namespace Modules\Product\Http\Resources\ProductComposition;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Http\Resources\ProductAttributeValue\SummaryAttributeResource;

class ParentAttributeResource extends JsonResource
{
     public function toArray($request): array
     {
          return [
               'product_id' => $this->parentProduct?->id,
               'product_title' => $this->parentProduct?->title,
               'composition_id' => $this->id,
               'date_in' => $this->date_in,
               'date_out' => $this->date_out,
               'attributes' => SummaryAttributeResource::collection($this->whenLoaded('parentAttributeValues')),
          ];
     }
}
