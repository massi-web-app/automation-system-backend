<?php

namespace Modules\Requisition\Http\Resources\AssignmentStrategy;

use Illuminate\Http\Resources\Json\JsonResource;

class ApproverListResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => data_get($this, 'id'),
            'name' =>  data_get($this, 'name'),
        ];
    }
}
