<?php

namespace Modules\Requisition\Http\Resources\Requisition;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'manager_id' => $this->manager_id,
        ];
    }
}
