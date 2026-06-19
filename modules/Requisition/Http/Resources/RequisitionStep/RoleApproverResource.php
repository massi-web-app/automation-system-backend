<?php

namespace Modules\Requisition\Http\Resources\RequisitionStep;

use Illuminate\Http\Resources\Json\JsonResource;

class RoleApproverResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}
