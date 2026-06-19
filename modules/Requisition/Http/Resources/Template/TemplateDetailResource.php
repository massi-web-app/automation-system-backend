<?php

namespace Modules\Requisition\Http\Resources\Template;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionStep\StepDetailResource;
use Modules\Requisition\Http\Resources\RequisitionType\RequisitionTypesResource;

class TemplateDetailResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            'id' => $this->id,

            $this->merge(new TemplateBasicResource($this)),

            'requisition_type' => new RequisitionTypesResource($this->whenLoaded('requisitionType')),
            'requisition_steps' =>  StepDetailResource::collection($this->whenLoaded('steps'))
        ];
    }
}
