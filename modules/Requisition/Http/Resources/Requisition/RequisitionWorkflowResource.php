<?php

namespace Modules\Requisition\Http\Resources\Requisition;

use Illuminate\Support\Collection;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\Workflow\NextResource;
use Modules\Requisition\Http\Resources\Workflow\CurrentResource;
use Modules\Requisition\Http\Resources\Workflow\PreviousResource;

class RequisitionWorkflowResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'previous' => PreviousResource::collection($this->previous),
            'current' => CurrentResource::collection($this->current),
            'next' => NextResource::collection($this->next),
        ];
    }
}
