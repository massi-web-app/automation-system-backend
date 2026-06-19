<?php

namespace Modules\Requisition\Http\Resources\RequisitionAccess;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Requisition\Http\Resources\RequisitionSetting\SettingResource;

class AccessResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,

            'setting' => new SettingResource($this->whenLoaded('setting')),
            'resource' => $this->whenLoaded('resource', function ($resource) {
                return [
                    'id' => $resource->id,
                    'type' => $this->resource_type,
                    'title' => $resource->title
                ];
            }),

            'target' => $this->whenLoaded('target', function ($target) {
                return [
                    'id' => $this->target_id,
                    'type' => $this->target_type,
                    'name' => $this->target_name,
                ];
            }),

            'is_all_target' => $this->isAllTarget(),

            'is_active' => $this->is_active,
        ];
    }
}
