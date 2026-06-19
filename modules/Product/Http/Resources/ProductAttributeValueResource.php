<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductAttributeValueResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'serial_item_index' => $this->serial_item_index,
            'display_value' => $this->display_value,
            'raw_value' => $this->value,
            'attribute' => new ProductAttributeResource($this->whenLoaded('attribute')),
            'selected_option' => $this->when(
                $this->attribute && $this->attribute->is_selectable && $this->relationLoaded('selectedOption'),
                new ProductAttributeOptionResource($this->selectedOption)
            ),

            'is_general' => $this->when($this->attribute, $this->attribute->is_general),
        ];
    }
}
