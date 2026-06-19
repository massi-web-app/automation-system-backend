<?php

namespace Modules\Requisition\Http\Resources\RequisitionAction;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;

class ActionWithCodeResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            'title' => $this->title,

            'description' => $this->description,

            $this->whenLoaded('actionType', function () {
                return $this->merge(['code' => $this->code]);
            }),

        ];
    }
}
