<?php

namespace Modules\Requisition\Http\Resources\Workflow;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionAction\ActionWithCodeResource;
use Modules\Requisition\Http\Resources\RequisitionFile\BasicFileResource;
use Modules\Requisition\Http\Resources\RequisitionFlow\FlowPreviousResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepWorkflowResource;
use Modules\Requisition\Http\Resources\TemplateStep\TemplateStepBasicResource;

class PreviousResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            'requisition_flow' => new FlowPreviousResource($this),

            'step' => new StepWorkflowResource($this->whenLoaded('step')),

            'action' => new ActionWithCodeResource($this->whenLoaded('action')),

            'template_step' => new TemplateStepBasicResource(
                $this->whenLoaded(
                    'templateSteps',
                    fn() => $this->getCurrentTemplateStep()
                )
            ),

            'files' => BasicFileResource::collection($this->whenLoaded('visibleFiles')),
        ];
    }
}
