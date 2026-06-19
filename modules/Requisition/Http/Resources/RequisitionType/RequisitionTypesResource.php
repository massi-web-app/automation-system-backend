<?php

namespace Modules\Requisition\Http\Resources\RequisitionType;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\Template\TemplateResource;

class RequisitionTypesResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            
            'templates' => TemplateResource::collection($this->whenLoaded('templates')),
        ];
    }
}
