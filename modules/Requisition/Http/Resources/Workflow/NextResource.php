<?php

namespace Modules\Requisition\Http\Resources\Workflow;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepWorkflowResource;

class NextResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'step' => new StepWorkflowResource($this),
        ];
    }
}
