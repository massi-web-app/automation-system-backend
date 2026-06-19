<?php

namespace Modules\Requisition\Http\Resources\Inbox;

use Illuminate\Http\Resources\Json\JsonResource;

use Modules\Requisition\Http\Resources\Inbox\NextResource;
use Modules\Requisition\Http\Resources\Inbox\CurrentResource;
use Modules\Requisition\Http\Resources\Inbox\PreviousResource;
use Modules\Requisition\Http\Resources\RequisitionFile\BasicFileResource;

class DetailInboxResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'previous' => PreviousResource::collection($this->previous),
            'current' => CurrentResource::collection($this->current),
            'next' => NextResource::collection($this->next)
        ];
    }
}
