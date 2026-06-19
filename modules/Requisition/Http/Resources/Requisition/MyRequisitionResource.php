<?php

namespace Modules\Requisition\Http\Resources\Requisition;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\Template\TemplateDetailResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepDetailResource;
use Modules\Requisition\Http\Resources\RequisitionFlow\CurrentFlowResource;
use Modules\Requisition\Http\Resources\RequisitionFile\RequisitionFileResource;

class MyRequisitionResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            $this->merge(new RequisitionBasicResource($this)),

            'current_flow' => new CurrentFlowResource($this->whenLoaded('activeFlow')),
            'template' => new TemplateDetailResource($this->whenLoaded('templateWithTrashed')),
            'files' => RequisitionFileResource::collection($this->whenLoaded('requesterFiles')),

            'current_step' => new StepDetailResource(
                $this->whenLoaded(
                    'activeFlow',
                    fn() => $this->activeFlow->step
                ),
            ),
        ];
    }
}
