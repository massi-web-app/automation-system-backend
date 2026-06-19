<?php

namespace Modules\Requisition\Http\Resources\RequisitionStep;

use Illuminate\Http\Resources\Json\JsonResource;

class UserApproverResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->full_name,
        ];
    }
}
