<?php

namespace Modules\Requisition\Http\Resources\Inbox;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\Template\TemplateBasicResource;
use Modules\Requisition\Http\Resources\RequisitionFile\BasicFileResource;
use Modules\Requisition\Http\Resources\Requisition\RequisitionWithUserResource;
use Modules\Requisition\Http\Resources\RequisitionAction\ActionWithCodeResource;

class HistoryResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            $this->merge(new RequisitionWithUserResource($this)),

            'requisition_flow_id' => $this->id,

            'template' => new TemplateBasicResource($this->whenLoaded('templateWithTrashed')),

            'action' => new ActionWithCodeResource($this->whenLoaded('lastActionForAuthUser')),

            'files' => BasicFileResource::collection($this->whenLoaded('requesterFiles')),
        ];
    }
}
