<?php

namespace Modules\Requisition\Http\Resources\RequisitionAction;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\ActionType\ActionTypeResource;

class ActionDetailResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            'title' => $this->title,

            'description' => $this->description,

            'action_type' => new ActionTypeResource($this->whenLoaded('actionType')),
        ];
    }
}
