<?php

namespace Modules\Requisition\Http\Resources\Inbox;

use Illuminate\Http\Resources\Json\JsonResource;

class RelationTitleResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title
        ];
    }
}
