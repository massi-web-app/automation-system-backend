<?php

namespace Modules\Product\Http\Resources\Receipt;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Models\Receipt;

class ShowItemProductAttributeResource extends JsonResource
{

    public function toArray($request): array
    {


        return [
            'attribute_id' => $this->attribute->id,
            'attribute_name' => $this->attribute->name,
            'attribute_value' => $this->attribute->is_selectable ? $this->selectedOption->name : $this->value
        ];

    }

}
