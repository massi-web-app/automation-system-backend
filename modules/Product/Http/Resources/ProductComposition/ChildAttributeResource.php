<?php

namespace Modules\Product\Http\Resources\ProductComposition;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Http\Resources\ProductAttributeValue\SummaryAttributeResource;

class ChildAttributeResource extends JsonResource
{
     public function toArray($request): array
     {
          return [
               'product_id' => $this->childProduct?->id,
               'product_title' => $this->childProduct?->title,
               'composition_id' => $this->id,
               'date_in' => $this->date_in,
               'date_out' => $this->date_out,
               'attributes' => SummaryAttributeResource::collection($this->whenLoaded('childAttributeValues')),
               'children' => new SubProductResource($this->whenLoaded('childrenHierarchy'))
          ];
     }
}
