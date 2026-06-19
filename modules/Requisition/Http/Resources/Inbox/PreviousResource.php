<?php

namespace Modules\Requisition\Http\Resources\Inbox;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionFile\BasicFileResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepWorkflowResource;
use Modules\Requisition\Http\Resources\TemplateStep\TemplateStepBasicResource;
use Modules\Requisition\Http\Resources\RequisitionAction\ActionWithCodeResource;
use Modules\Requisition\Http\Resources\RequisitionFlow\FlowPreviousForInboxResource;

class PreviousResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            'requisition_flow' => new FlowPreviousForInboxResource($this),

            'step' => new StepWorkflowResource($this->whenLoaded('step')),

            'action' => new ActionWithCodeResource($this->whenLoaded('action')),

            'template_step' => new TemplateStepBasicResource($this->whenLoaded('templateStep')),

            'files' => BasicFileResource::collection($this->whenLoaded('files')),
        ];
    }
}
