<?php

namespace Modules\Requisition\Http\Resources\Requisition;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionFile\RequisitionFileResource;
use Modules\Requisition\Http\Resources\RequisitionFlow\CurrentFlowResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepDetailResource;
use Modules\Requisition\Http\Resources\Template\TemplateDetailResource;
use Modules\Requisition\Http\Resources\RequisitionFlow\FlowDetailResource;

class RequisitionDetailResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            $this->merge(new RequisitionBasicResource($this)),

            'user' => new UserResource($this->whenLoaded('user')),
            'department' => new DepartmentResource($this->whenLoaded('department')),
            'template' => new TemplateDetailResource($this->whenLoaded('template')),
            'flows' => FlowDetailResource::collection($this->whenLoaded('flows')),
            'current_flow' => new CurrentFlowResource($this->whenLoaded('activeFlow')),
            'files' => RequisitionFileResource::collection($this->whenLoaded('requesterFiles')),
            'last_template_step' => $this->whenLoaded('latestTemplateStep', function ($templateStep) {
                return [
                    'template' => new TemplateDetailResource($templateStep->template),
                    'step' => new StepDetailResource($templateStep->step)
                ];
            }),
        ];
    }
}
