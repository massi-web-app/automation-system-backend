<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Http\Resources\InputType\basicResource;

class ProductAttributeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            // 'is_required' => $this->is_required,
            'is_selectable' => $this->is_selectable,
            'is_unique' => $this->is_unique,
            'is_general' => $this->is_general,
            'description' => $this->description,
            'type' => $this->is_general ? 'general' : 'serial',
            'input_type' => new basicResource($this->whenLoaded('inputType'))
        ];
    }
}
