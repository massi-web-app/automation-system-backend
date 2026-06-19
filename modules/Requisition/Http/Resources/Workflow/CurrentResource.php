<?php

namespace Modules\Requisition\Http\Resources\Workflow;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionFlow\FlowPreviousResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepWorkflowResource;
use Modules\Requisition\Http\Resources\TemplateStep\TemplateStepBasicResource;

class CurrentResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            'requisition_flow' => new FlowPreviousResource($this),

            'step' => new StepWorkflowResource($this->whenLoaded('step')),

            'template_step' => new TemplateStepBasicResource(
                $this->whenLoaded(
                    'templateSteps',
                    fn() => $this->getCurrentTemplateStep()
                )
            ),
        ];
    }
}
