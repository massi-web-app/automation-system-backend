<?php

namespace Modules\Requisition\Http\Resources\RequisitionStep;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;

class StepBasicResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'approver_type' => $this->approver_type,
        ];
    }
}
