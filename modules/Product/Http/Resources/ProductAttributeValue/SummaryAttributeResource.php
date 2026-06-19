<?php

namespace Modules\Product\Http\Resources\ProductAttributeValue;

use Illuminate\Http\Resources\Json\JsonResource;

class SummaryAttributeResource extends JsonResource
{
     public function toArray($request): array
     {
          return [
               'name' => $this->attribute?->name,
               'value' => $this->display_value,
               'type' => $this->whenLoaded(
                    'attributeType',
                    fn() => $this->attributeType->title
               )
          ];
     }
}
