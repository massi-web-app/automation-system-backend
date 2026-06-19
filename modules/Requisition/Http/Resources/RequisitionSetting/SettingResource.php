<?php

namespace Modules\Requisition\Http\Resources\RequisitionSetting;

use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'schedule_type' => $this->schedule_type,
            'payload' => $this->payload,
        ];
    }
}
