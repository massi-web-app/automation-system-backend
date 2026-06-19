<?php

namespace Modules\User\Http\Resources\Analytics;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\User\Http\Resources\Analytics\SimChargeRequestResource;

class AnalyticsResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'sim_charge_request' => new SimChargeRequestResource($this->simChargeRequestDto),
            'requisitions' => new RequisitionResource($this->requisitions),
            'flows' => new FlowResource($this->flows),
        ];
    }
}
