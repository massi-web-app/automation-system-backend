<?php

namespace Modules\Requisition\Http\Resources\RequisitionFile;

use Illuminate\Http\Resources\Json\JsonResource;


class BasicFileResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            'id' => $this->id,
            'name' => $this->original_name,
            'extension' => $this->extension,
            'size' => $this->size,

            'download_path' => "/requisition-files/$this->id/download"
        ];
    }
}
