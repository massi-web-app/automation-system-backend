<?php

namespace Modules\Requisition\Http\Resources\AssignmentStrategy;

use Illuminate\Http\Resources\Json\JsonResource;

class AssignmentDetailResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->title,
            'description' => $this->description
        ];
    }
}
