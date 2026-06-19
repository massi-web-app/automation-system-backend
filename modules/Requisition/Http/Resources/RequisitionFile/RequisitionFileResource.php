<?php

namespace Modules\Requisition\Http\Resources\RequisitionFile;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\Requisition\RequisitionBasicResource;
use Modules\Requisition\Http\Resources\RequisitionFlow\FlowBackResource;

class RequisitionFileResource extends JsonResource
{

    public function toArray($request): array
    {
        return [

            'id' => $this->id,
            'name' => $this->original_name,
            'extension' => $this->extension,
            'size' => $this->size,

            'requisition' => $this->whenLoaded(
                'requisition',
                [$this, 'requisitionResource'],
                $this->requisition_id
            ),

            'requisition_flow' => $this->whenLoaded(
                'flow',
                [$this, 'flowResource'],
                $this->requisition_flow_id
            ),

            'uploaded_by' => $this->whenLoaded(
                'uploadedBy',
                [$this, 'uploadedByResource'],
                $this->uploaded_by
            ),

            'upload_by_requester' => is_null($this->requisition_flow_id),

            'download_path' => "/requisition-files/$this->id/download",
        ];
    }

    private function requisitionResource()
    {
        return new RequisitionBasicResource($this->requisition);
    }

    private function flowResource()
    {
        return new FlowBackResource($this->flow);
    }

    private function uploadedByResource()
    {
        return new UploadedByResource($this->uploadedBy);
    }
}
