<?php

namespace Modules\Requisition\Http\Resources\RequisitionFile;

use Illuminate\Http\Resources\Json\JsonResource;

class UploadedByResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->full_name,
        ];
    }
}
