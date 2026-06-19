<?php

namespace Modules\Requisition\Http\Resources\RequisitionAccess;

use Illuminate\Http\Resources\Json\JsonResource;

class GroupAccessResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'resource' => [
                'id' => $this->id,
                'type' => $this->type,
                'title' => $this->title,
            ],
            'items' => AccessResource::collection($this->items),
            'sub_items' => AccessResource::collection($this->subItems),
        ];
    }
}
