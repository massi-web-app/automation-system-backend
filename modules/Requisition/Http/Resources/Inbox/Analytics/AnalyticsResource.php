<?php

namespace Modules\Requisition\Http\Resources\Inbox\Analytics;

use Illuminate\Http\Resources\Json\JsonResource;

class AnalyticsResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'analytics_for_requisition' => new ForRequisitionResource($this->requisition),
            'analytics_for_actions' => new ForActionResource($this->flows),
        ];
    }
}
