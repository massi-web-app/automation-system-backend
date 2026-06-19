<?php

namespace Modules\Requisition\Http\Resources\Requisition;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\Template\TemplateDetailResource;
use Modules\Requisition\Http\Resources\RequisitionFlow\FlowDetailResource;
use Modules\Requisition\Http\Resources\Template\TemplateResource;

class RequisitionWithTemplateResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            $this->merge(new RequisitionBasicResource($this)),
            'template' => new TemplateResource($this->whenLoaded('template')),
        ];
    }
}
