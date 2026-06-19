<?php

namespace Modules\Requisition\Http\Resources\Requisition;

use Illuminate\Http\Resources\Json\JsonResource;

class RequisitionInvolveResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            $this->merge(new RequisitionBasicResource($this)),

            'user' => new UserSummaryResource($this->whenLoaded('user')),
        ];
    }
}
