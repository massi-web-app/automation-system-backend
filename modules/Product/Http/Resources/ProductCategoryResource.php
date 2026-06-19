<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductCategoryResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'image' => !empty($this->image) ? Storage::disk('product_category_disk')->url($this->image) : null,
            'children' => ProductCategoryResource::collection($this->whenLoaded('children')),
        ];
    }

}
