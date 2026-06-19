<?php

namespace Modules\Product\Http\Resources\Product;

use Illuminate\Http\Resources\Json\JsonResource;

class SearchResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'product_category_id' => $this->product_category_id,
            'min_stock_alert' => $this->min_stock_alert
        ];
    }
}
