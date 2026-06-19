<?php

namespace Modules\Requisition\Http\Resources\Requisition;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;


class RequisitionBasicResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'description' => $this->description,
            'request_number' => $this->request_number,
            'status' => $this->status,
            'created_at' => $this->created_at_ms,
            'updated_at' => $this->updated_at_ms,
        ];
    }
}
