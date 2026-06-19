<?php

namespace Modules\Product\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductUnitResource extends JsonResource
{
    public function toArray(Request $request):array
    {
        return [
            'id'=>$this->id,
            'is_base_unit' => $this->is_base_unit,
            'conversion_to_base' => $this->conversion_to_base,
            'unit'=>new UnitResource($this->whenLoaded('unit'))
        ];

    }

}
