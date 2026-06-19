<?php

namespace Modules\Requisition\Http\Resources\RequisitionStepAction;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionAction\ActionDetailResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepDetailResource;
use Modules\Requisition\Http\Resources\Template\TemplateDetailResource;

class StepActionDetailResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            'is_active' => $this->is_active,

            'requisition_action' => new ActionDetailResource($this->whenLoaded('requisitionAction')),

            'requisition_step' => new StepDetailResource($this->whenLoaded('requisitionStep')),

            'requisition_template' => new TemplateDetailResource($this->whenLoaded('requisitionTemplate')),
        ];
    }
}
