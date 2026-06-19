<?php

namespace Modules\Product\Http\Resources\InputType;

use Illuminate\Http\Resources\Json\JsonResource;

class basicResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
        ];
    }
}
