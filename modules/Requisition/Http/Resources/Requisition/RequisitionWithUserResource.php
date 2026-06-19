<?php

namespace Modules\Requisition\Http\Resources\Requisition;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;


class RequisitionWithUserResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'description' => $this->description,
            'request_number' => $this->request_number,
            'status' => $this->status,

            'user' => new UserResource($this->whenLoaded('user')),

            'created_at' => $this->created_at_ms,
            'updated_at' => $this->updated_at_ms
        ];
    }
}
