<?php

namespace Modules\Requisition\Http\Resources\Inbox;

use Illuminate\Http\Resources\Json\JsonResource;

class RequesterResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'fullname' => $this->colleague?->full_name
        ];
    }
}
