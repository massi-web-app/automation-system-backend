<?php

namespace Modules\Requisition\Http\Resources\RequisitionFlow;

use Illuminate\Http\Resources\Json\JsonResource;

class UserDeciderResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->full_name,
        ];
    }
}
