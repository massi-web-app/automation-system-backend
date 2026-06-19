<?php

namespace Modules\Requisition\Http\Resources\ActionType;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;

class ActionTypeResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'code' => $this->code,
        ];
    }
}
