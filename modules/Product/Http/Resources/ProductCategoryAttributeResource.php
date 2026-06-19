<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductCategoryAttributeResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'input_type' => [
                'id' => $this->inputType->id,
                'title' => $this->inputType->title,
                'description' => $this->inputType->description,
            ],
            'is_selectable' => $this->is_selectable,
            'is_unique' => $this->is_unique,
            'is_general' => $this->is_general,
            'description' => $this->description,
            "select_options" => $this->selectedOptions,
            "position" => $this->whenPivotLoaded(
                'product_category_attribute',
                fn() => $this->pivot->position
            ),
            "is_required" => $this->whenPivotLoaded(
                'product_category_attribute',
                fn(): bool => $this->pivot->is_required
            ),
        ];
    }
}
